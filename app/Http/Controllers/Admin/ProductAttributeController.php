<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAttributeRequest;
use App\Http\Requests\UpdateAttributeRequest;
use Attribute;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductAttributeController extends Controller
{
     public function index(): JsonResponse
    {
        $attributes = Attribute::with('values')->latest()->get();

        return response()->json([
            'success' => true,
            'data' => $attributes,
        ]);
    }

    public function store(StoreAttributeRequest $request): JsonResponse
    {
        $attribute = Attribute::create($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Attribute created successfully.',
            'data' => $attribute->load('values'),
        ], 201);
    }

    public function show(int $id): JsonResponse
    {
        $attribute = Attribute::with('values')->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $attribute,
        ]);
    }

    public function update(
        UpdateAttributeRequest $request,
        int $id
    ): JsonResponse {
        $attribute = Attribute::findOrFail($id);

        $attribute->update($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Attribute updated successfully.',
            'data' => $attribute->load('values'),
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $attribute = Attribute::findOrFail($id);

        $attribute->delete();

        return response()->json([
            'success' => true,
            'message' => 'Attribute deleted successfully.',
        ]);
    }
}
