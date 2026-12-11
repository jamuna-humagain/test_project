<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductCustomFieldRequest;
use App\Http\Requests\UpdateProductCustomFieldRequest;
use App\Models\Product;
use App\Models\ProductCustomField;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class ProductCustomFieldController extends Controller
{
     public function index(int $productId): JsonResponse
    {
        $product = Product::findOrFail($productId);

        $fields = $product->customFields()
            ->orderBy('sort_order')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $fields,
        ]);
    }


    public function store(StoreProductCustomFieldRequest $request,
    int $productId):JsonResponse{
        $product = Product::findOrFail($productId);
        $field = $product->customFields()->create($request->validated());

        return response()->json([
            'success'=>true,
            'message'=>'Custom field created successfully',
            'data'=>$field,
        ],201);
    }


    // public function store(
    //     StoreProductCustomFieldRequest $request,
    //     int $productId
    // ): JsonResponse {
    //     $product = Product::findOrFail($productId);

    //     $validated = $request->validated();

    //     $exists = ProductCustomField::where('product_id', $product->id)
    //         ->where('field_key', $validated['field_key'])
    //         ->exists();

    //     if ($exists) {
    //         throw ValidationException::withMessages([
    //             'field_key' => 'This field key already exists for this product.',
    //         ]);
    //     }

    //     $field = $product->customFields()->create($validated);

    //     return response()->json([
    //         'success' => true,
    //         'message' => 'Custom field created successfully.',
    //         'data' => $field,
    //     ], 201);
    // }

    public function show(int $productId, int $fieldId): JsonResponse
    {
        $field = ProductCustomField::where('product_id', $productId)
            ->findOrFail($fieldId);

        return response()->json([
            'success' => true,
            'data' => $field,
        ]);
    }


    public function update(UpdateProductCustomFieldRequest $request,int $productId,int $fieldId):JsonResponse{
        $product = Product::findOrFail($productId);
        $field = $product->customFields()->findOrFail($fieldId);

        $field->update($request->validated());

        return response()->json([
            'success'=>true,
            'message'=>'Custom field updated successfully',
            'data'=>$field->fresh(),
        ],201);

    }
    // public function update(
    //     UpdateProductCustomFieldRequest $request,
    //     int $productId,
    //     int $fieldId
    // ): JsonResponse {
    //     $product = Product::findOrFail($productId);

    //     $field = $product->customFields()->findOrFail($fieldId);

    //     $validated = $request->validated();

    //     if (
    //         isset($validated['field_key']) &&
    //         $validated['field_key'] !== $field->field_key
    //     ) {
    //         $exists = ProductCustomField::where('product_id', $product->id)
    //             ->where('field_key', $validated['field_key'])
    //             ->where('id', '!=', $field->id)
    //             ->exists();

    //         if ($exists) {
    //             throw ValidationException::withMessages([
    //                 'field_key' => 'This field key already exists for this product.',
    //             ]);
    //         }
    //     }

    //     $field->update($validated);

    //     return response()->json([
    //         'success' => true,
    //         'message' => 'Custom field updated successfully.',
    //         'data' => $field->fresh(),
    //     ]);
    // }

    public function destroy(int $productId, int $fieldId): JsonResponse
    {
        $field = ProductCustomField::where('product_id', $productId)
            ->findOrFail($fieldId);

        $field->delete();

        return response()->json([
            'success' => true,
            'message' => 'Custom field deleted successfully.',
        ]);
    }
}
