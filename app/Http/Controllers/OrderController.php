<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use DB;
use Dotenv\Exception\ValidationException;
use Illuminate\Http\Request;

class OrderController extends Controller
{
  
public function store(Request $request)
{
    $validated = $request->validate([
        'items' => 'required|array|min:1',
        'items.*.product_id' => 'required|integer|distinct|exists:products,id',
        'items.*.quantity' => 'required|integer|min:1',
    ]);

    $order = DB::transaction(function () use ($validated, $request) {

        $totalAmount = 0;
        $orderItems = [];

        foreach ($validated['items'] as $item) {

            $product = Product::where('id', $item['product_id'])
                ->lockForUpdate()
                ->first();

            if (!$product || !$product->status) {
                throw ValidationException::withMessages([
                    'product' => 'One or more products are unavailable.'
                ]);
            }

            if (!$product->category || !$product->category->status) {
                throw ValidationException::withMessages([
                    'category' => 'One or more product categories are unavailable.'
                ]);
            }

            if ($product->stock < $item['quantity']) {
                throw ValidationException::withMessages([
                    'stock' => "Insufficient stock for {$product->name}."
                ]);
            }

            $subtotal = $product->price * $item['quantity'];

            $totalAmount += $subtotal;

            $orderItems[] = [
                'product_id' => $product->id,
                'quantity' => $item['quantity'],
                'price' => $product->price,
            ];

            $product->decrement('stock', $item['quantity']);
        }

        $order = Order::create([
            'user_id' => $request->user()->id,
            'total_amount' => $totalAmount,
            'status' => 'pending',
        ]);

        $order->orderItems()->createMany($orderItems);

        return $order;
    });

    $order->load('orderItems.product');

    return response()->json([
        'success' => true,
        'message' => 'Order placed successfully',
        'data' => $order
    ], 201);
}
}