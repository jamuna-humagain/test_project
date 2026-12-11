<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductVariantRequest;
use App\Http\Requests\UpdateProductVariantRequest;
use App\Models\Product;
use App\Models\ProductVariant;
use DB;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class ProductVariantController extends Controller
{
    public function index(int $productId): JsonResponse
    {
        $product = Product::findOrFail($productId);

        $variants = $product->variants()
            ->with('attributeValues.attribute')
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'data' => $variants,
        ]);
    }


  
    public function store(
        StoreProductVariantRequest $request,
        int $productId
    ): JsonResponse {
        $product = Product::findOrFail($productId);

        $validated = $request->validated();

        $variant = DB::transaction(function () use ($product, $validated) {
            $attributeValueIds = $validated['attribute_value_ids'];

            $this->validateAttributeValues($product, $attributeValueIds);

            $variant = $product->variants()->create([
                'sku' => $validated['sku'],
                'price' => $validated['price'],
                'stock' => $validated['stock'],
                'status' => $validated['status'] ?? true,
            ]);

            $variant->attributeValues()->sync($attributeValueIds);

            return $variant;
        });

        return response()->json([
            'success' => true,
            'message' => 'Product variant created successfully.',
            'data' => $variant->load('attributeValues.attribute'),
        ], 201);
    }

    public function show(int $productId, int $variantId): JsonResponse
    {
        $variant = ProductVariant::where('product_id', $productId)
            ->with('attributeValues.attribute')
            ->findOrFail($variantId);

        return response()->json([
            'success' => true,
            'data' => $variant,
        ]);
    }


 
    public function update(
        UpdateProductVariantRequest $request,
        int $productId,
        int $variantId
    ): JsonResponse {
        $product = Product::findOrFail($productId);

        $variant = $product->variants()->findOrFail($variantId);

        $validated = $request->validated();

        DB::transaction(function () use ($product, $variant, $validated) {
            if (array_key_exists('attribute_value_ids', $validated)) {
                $this->validateAttributeValues(
                    $product,
                    $validated['attribute_value_ids']
                );

                $variant->attributeValues()->sync(
                    $validated['attribute_value_ids']
                );
            }

            $variant->update([
                'sku' => $validated['sku'] ?? $variant->sku,
                'price' => $validated['price'] ?? $variant->price,
                'stock' => $validated['stock'] ?? $variant->stock,
                'status' => $validated['status'] ?? $variant->status,
            ]);
        });

        return response()->json([
            'success' => true,
            'message' => 'Product variant updated successfully.',
            'data' => $variant->fresh()->load('attributeValues.attribute'),
        ]);
    }

    public function destroy(int $productId, int $variantId): JsonResponse
    {
        $variant = ProductVariant::where('product_id', $productId)
            ->findOrFail($variantId);

        $variant->delete();

        return response()->json([
            'success' => true,
            'message' => 'Product variant deleted successfully.',
        ]);
    }

    private function validateAttributeValues(
        Product $product,
        array $attributeValueIds
    ): void {
        $validIds = DB::table('attribute_values')
            ->join(
                'product_attributes',
                'product_attributes.attribute_id',
                '=',
                'attribute_values.attribute_id'
            )
            ->where('product_attributes.product_id', $product->id)
            ->whereIn('attribute_values.id', $attributeValueIds)
            ->pluck('attribute_values.id')
            ->unique()
            ->values()
            ->all();

        if (count($validIds) !== count($attributeValueIds)) {
            throw ValidationException::withMessages([
                'attribute_value_ids' =>
                    'One or more attribute values do not belong to this product.',
            ]);
        }

        $attributeIds = DB::table('attribute_values')
            ->whereIn('id', $attributeValueIds)
            ->pluck('attribute_id');

        if ($attributeIds->unique()->count() !== $attributeIds->count()) {
            throw ValidationException::withMessages([
                'attribute_value_ids' =>
                    'Select only one value for each attribute.',
            ]);
        }
    }
}
