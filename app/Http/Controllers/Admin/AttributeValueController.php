<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAttributeValueRequest;
use App\Http\Requests\UpdateAttributeValueRequest;
use App\Models\AttributeValue;
use Attribute;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class AttributeValueController extends Controller
{
    public function index(int $attributeId): JsonResponse
    {
        $attribute = Attribute::findOrFail($attributeId);


        return response()->json([
            'success' => true,
            'data' => $attribute->values,
        ]);
    }

    public function store(
        StoreAttributeValueRequest $request,
        int $attributeId
    ): JsonResponse {
        $attribute = Attribute::findOrFail($attributeId);
        

        $value=$attribute->value()->create(
            $request->validated()['value']
            ?['value'=>$request->validated()['value']] : []
        );
        return response()->json([
            'success'=>true,
            'message'=>'Attribute value created successfully',
            'data'=>$value,
        ],201);
    }


    // public function store(
    //     StoreAttributeValueRequest $request,
    //     int $attributeId
    // ): JsonResponse {
    //     $attribute = Attribute::findOrFail($attributeId);

    //     $validated = $request->validated();

    //     if ($validated['attribute_id'] !== $attribute->id) {
    //         throw ValidationException::withMessages([
    //             'attribute_id' => 'The attribute ID does not match the URL.',
    //         ]);
    //     }

    //     $this->ensureValueIsUnique($attribute->id, $validated['value']);

    //     $value = $attribute->values()->create([
    //         'value' => $validated['value'],
    //     ]);

    //     return response()->json([
    //         'success' => true,
    //         'message' => 'Attribute value created successfully.',
    //         'data' => $value,
    //     ], 201);
    // }
    public function show(int $attributeId, int $valueId): JsonResponse
    {
        $value = AttributeValue::where('attribute_id', $attributeId)
            ->findOrFail($valueId);

        return response()->json([
            'success' => true,
            'data' => $value,
        ]);
    }

    public function update(
        UpdateAttributeValueRequest $request,
        int $attributeId,
        int $valueId
    ): JsonResponse {
        $value = AttributeValue::where('attribute_id', $attributeId)
            ->findOrFail($valueId);

            $value->updated($request->validated());
            return response()->json([
                'success'=>true,
                'message'=>'Attribute value updated successfully',
                'data'=>$value->fresh(),
            ]);
      
    }

    // public function update(
    //     UpdateAttributeValueRequest $request,
    //     int $attributeId,
    //     int $valueId
    // ): JsonResponse {
    //     $value = AttributeValue::where('attribute_id', $attributeId)
    //         ->findOrFail($valueId);

    //     $validated = $request->validated();

    //     if (
    //         isset($validated['attribute_id']) &&
    //         $validated['attribute_id'] !== $value->attribute_id
    //     ) {
    //         throw ValidationException::withMessages([
    //             'attribute_id' => 'An existing attribute value cannot be moved to another attribute.',
    //         ]);
    //     }

    //     if (isset($validated['value'])) {
    //         $this->ensureValueIsUnique(
    //             $value->attribute_id,
    //             $validated['value'],
    //             $value->id
    //         );
    //     }

    //     $value->update([
    //         'value' => $validated['value'] ?? $value->value,
    //     ]);

    //     return response()->json([
    //         'success' => true,
    //         'message' => 'Attribute value updated successfully.',
    //         'data' => $value->fresh(),
    //     ]);
    // }



    public function destroy(int $attributeId, int $valueId): JsonResponse
    {
        $value = AttributeValue::where('attribute_id', $attributeId)
            ->findOrFail($valueId);

            $value->delete();

            return response()->json([
                'success'=>true,
                'message'=>'Attribute value deleted successfully',
            ]);

       
    }

    // public function destroy(int $attributeId, int $valueId): JsonResponse
    // {
    //     $value = AttributeValue::where('attribute_id', $attributeId)
    //         ->findOrFail($valueId);

    //     if ($value->productVariants()->exists()) {
    //         throw ValidationException::withMessages([
    //             'attribute_value' =>
    //                 'This value is used by existing product variants and cannot be deleted.',
    //         ]);
    //     }

    //     $value->delete();

    //     return response()->json([
    //         'success' => true,
    //         'message' => 'Attribute value deleted successfully.',
    //     ]);
    // } 



    // private function ensureValueIsUnique(
    //     int $attributeId,
    //     string $value,
    //     ?int $ignoreId = null
    // ): void {
    //     $query = AttributeValue::where('attribute_id', $attributeId)
    //         ->where('value', $value);

    //     if ($ignoreId !== null) {
    //         $query->where('id', '!=', $ignoreId);
    //     }

    //     if ($query->exists()) {
    //         throw ValidationException::withMessages([
    //             'value' => 'This value already exists for this attribute.',
    //         ]);
    //     }
    // }
}
