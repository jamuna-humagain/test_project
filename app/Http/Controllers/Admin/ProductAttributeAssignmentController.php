<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\AssignProductAttributesRequest;
use App\Models\Product;
use DB;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class ProductAttributeAssignmentController extends Controller
{
     public function index(int $productId): JsonResponse
    {
        $product = Product::with('attributes.values')
            ->findOrFail($productId);

        return response()->json([
            'success' => true,
            'data' => $product->attributes,
        ]);
    }


    public function sync(AssignProductAttributesRequest $request,
    int $productId):JsonResponse{
        $product = Product::findOrFail($productId);
        $attributeIds = $request->validated()['attribute_ids'];

        DB::transaction(function() use ($product,$attributeIds){
        $product->attributes()->sync($attributeIds);
        } );

        return response()->json([
            'success'=>true,
            'message'=>'Product attribute assigned successfully',
            'data'=>$product->fresh()->load('attributes.values')->attributes,
        ]);
    }

    
    // public function sync(
    //     AssignProductAttributesRequest $request,
    //     int $productId
    // ): JsonResponse {
    //     $product = Product::findOrFail($productId);

    //     $attributeIds = $request->validated()['attribute_ids'];

    //     DB::transaction(function () use ($product, $attributeIds) {

    //         $existingVariantCount = $product->variants()->count();

    //         if ($existingVariantCount > 0) {
    //             $currentAttributeIds = $product->attributes()
    //                 ->pluck('attributes.id')
    //                 ->sort()
    //                 ->values();

    //             $newAttributeIds = collect($attributeIds)
    //                 ->sort()
    //                 ->values();

    //             if ($currentAttributeIds->diff($newAttributeIds)->isNotEmpty()) {
    //                 throw ValidationException::withMessages([
    //                     'attribute_ids' =>
    //                         'You cannot remove existing attributes after variants have been created.',
    //                 ]);
    //             }
    //         }

    //         $product->attributes()->sync($attributeIds);
    //     });

    //     return response()->json([
    //         'success' => true,
    //         'message' => 'Product attributes assigned successfully.',
    //         'data' => $product->fresh()->load('attributes.values')->attributes,
    //     ]);
    // }
}
