<?php

namespace App\Http\Controllers;

use App\Events\OrderPlaced;
use App\Http\Requests\StoreOrderRequest;
use App\Http\Requests\UpdateOrderStatusRequest;
use App\Models\Order;
use App\Models\Product;
use DB;
use Dotenv\Exception\ValidationException;
use Illuminate\Http\Request;

class OrderController extends Controller
{

    public function index()
    {
        $orders= Order::with(['customer:id,name,email,phone',
        'orderItems:id,order_id,product_id,product_name,quantity,price',
        ])->latest()->get();

        return response()->json([
            'success'=>true,
            'message'=>'Orders retrieved successfully',
            'data'=>$orders
        ],200);
    }

    public function show($id){
        $order = Order::with([
            'customer:id,name,email,phone',
            'orderItems',
            'orderItems.product',
            'orderItems.productVariant',
        ])->find($id);
        
        if(!$order){
            return response()->json([
                'success'=>false,
                'message'=>"Order not found",
            ],404);
        }
        return response()->json([
            'success'=>true,
            'message'=>'Order details retrieved successfully',
            'data'=>$order
        ],200);
    }

    public function update(UpdateOrderStatusRequest $request ,$id){
        $order = Order::find($id);

        if(!$order){
            return response()->json([
                'success'=>false,
                'message'=>'Order not found',
            ],404);
        }

        $validated = $request->validated();

        $order->update([
            'status' => $validated['status'],
        ]);

        return response()->json([
            'success'=>true,
            'message'=>'Order status updated successfully',
            'data'=>$order->fresh(),
        ],200);
    }

    public function destroy($id){
        //
    }
    public function store(StoreOrderRequest $request)
    {
        $validated = $request->validated();
        $customer = $request->user();

        $order = DB::transaction(function () use ($validated, $customer) {

            $totalAmount = 0;
            $orderItems = [];

            foreach ($validated['items'] as $item) {

              
                $product = Product::with('category')
                    ->whereKey($item['product_id'])
                    ->lockForUpdate()
                    ->first();

                if (!$product || !$product->status) {
                    throw ValidationException::withMessages([
                        'product' => 'One or more products are unavailable.',
                    ]);
                }

                if (!$product->category || !$product->category->status) {
                    throw ValidationException::withMessages([
                        'category' => 'The product category is unavailable.',
                    ]);
                }

                $hasVariants = $product->variants()->exists();
                $variant = null;
                $price = $product->price;
                $availableStock = $product->stock;
                $variantDetails = null;
                $variantSku = null;

                if ($hasVariants) {

                    if (empty($item['product_variant_id'])) {
                        throw ValidationException::withMessages([
                            'items' => "Please select a variant for {$product->name}.",
                        ]);
                    }

                
                    $variant = $product->variants()
                        ->whereKey($item['product_variant_id'])
                        ->lockForUpdate()
                        ->first();

                    if (!$variant || !$variant->status) {
                        throw ValidationException::withMessages([
                            'variant' => "The selected variant for {$product->name} is unavailable.",
                        ]);
                    }

                    $price = $variant->price;
                    $availableStock = $variant->stock;
                    $variantSku = $variant->sku;

                    $variantDetails = $variant->attributeValues()
                        ->with('attribute')
                        ->get()
                        ->map(function ($attributeValue) {
                            return [
                                'attribute' => $attributeValue->attribute->name,
                                'value' => $attributeValue->value,
                            ];
                        })
                        ->values()
                        ->toArray();

                } elseif (!empty($item['product_variant_id'])) {

                    throw ValidationException::withMessages([
                        'variant' => "This product does not have variants.",
                    ]);
                }

               
                if ($availableStock < $item['quantity']) {
                    throw ValidationException::withMessages([
                        'stock' => "Insufficient stock for {$product->name}.",
                    ]);
                }

                
                $submittedFields = $item['custom_fields'] ?? [];

                $customFieldDefinitions = $product->customFields()
                    ->where('status', true)
                    ->get();

                $allowedKeys = $customFieldDefinitions
                    ->pluck('field_key')
                    ->all();

                foreach ($submittedFields as $key => $value) {
                    if (!in_array($key, $allowedKeys, true)) {
                        throw ValidationException::withMessages([
                            'custom_fields' => "Invalid custom field: {$key}.",
                        ]);
                    }
                }

                $customFieldSnapshots = [];

                foreach ($customFieldDefinitions as $field) {

                    $value = $submittedFields[$field->field_key] ?? null;

                    if (
                        $field->is_required &&
                        ($value === null || $value === '')
                    ) {
                        throw ValidationException::withMessages([
                            'custom_fields' => "{$field->label} is required.",
                        ]);
                    }

                    if ($value !== null && $value !== '') {

                        if (
                            in_array($field->field_type, ['text', 'textarea'], true) &&
                            !is_string($value)
                        ) {
                            throw ValidationException::withMessages([
                                'custom_fields' => "{$field->label} must be text.",
                            ]);
                        }

                        if (
                            $field->field_type === 'number' &&
                            !is_numeric($value)
                        ) {
                            throw ValidationException::withMessages([
                                'custom_fields' => "{$field->label} must be a number.",
                            ]);
                        }

                        if (
                            $field->field_type === 'select' &&
                            !in_array($value, $field->options ?? [], true)
                        ) {
                            throw ValidationException::withMessages([
                                'custom_fields' => "Invalid selection for {$field->label}.",
                            ]);
                        }
                    }

                    if ($value !== null && $value !== '') {
                        $customFieldSnapshots[] = [
                            'label' => $field->label,
                            'field_key' => $field->field_key,
                            'field_type' => $field->field_type,
                            'value' => $value,
                        ];
                    }
                }

               
                $subtotal = (float) $price * $item['quantity'];
                $totalAmount += $subtotal;

               
                $orderItems[] = [
                    'product_id' => $product->id,
                    'product_variant_id' => $variant?->id,
                    'product_name' => $product->name,
                    'variant_sku' => $variantSku,
                    'variant_details' => $variantDetails,
                    'custom_fields' => $customFieldSnapshots ?: null,
                    'quantity' => $item['quantity'],
                    'price' => $price,
                ];

              
                if ($variant) {
                    $variant->decrement('stock', $item['quantity']);
                } else {
                    $product->decrement('stock', $item['quantity']);
                }
            }

           
            $order = Order::create([
                'customer_id' => $customer->id,
                'total_amounts' => $totalAmount,
                'status' => 'pending',
            ]);

            $order->orderItems()->createMany($orderItems);

            return $order;
        });

        $order->load('orderItems.product', 'orderItems.productVariant');

        OrderPlaced::dispatch($order);
        
        return response()->json([
            'success' => true,
            'message' => 'Order placed successfully.',
            'data' => $order,
        ], 201);
    }
}