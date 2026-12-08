<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->latest()->get();

        return response()->json([
            'success' => true,
            'message' => 'Products retrieved successfully',
            'data' => $products
        ], 200);
    }


    public function show($id)
    {
        $product = Product::with('category')->find($id);

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Product not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Product retrieved successfully',
            'data' => $product
        ], 200);
    }


    public function store(Request $request)
{
    $validated = $request->validate([
        'category_id' => 'required|exists:categories,id',
        'name' => 'required|string|max:255',
        'description' => 'nullable|string',
        'price' => 'required|numeric|min:0',
        'stock' => 'required|integer|min:0',
        'image' => 'nullable|string',
        'status' => 'boolean',
    ]);

    $product = Product::create($validated);

    return response()->json([
        'success' => true,
        'message' => 'Product created successfully',
        'data' => $product
    ], 201);
}

public function update(Request $request, $id)
{
    $product = Product::find($id);

    if (!$product) {
        return response()->json([
            'success' => false,
            'message' => 'Product not found'
        ], 404);
    }

    $validated = $request->validate([
        'category_id' => 'sometimes|required|exists:categories,id',
        'name' => 'sometimes|required|string|max:255',
        'description' => 'nullable|string',
        'price' => 'sometimes|required|numeric|min:0',
        'stock' => 'sometimes|required|integer|min:0',
        'image' => 'nullable|string',
        'status' => 'sometimes|boolean',
    ]);

    $product->update($validated);

    return response()->json([
        'success' => true,
        'message' => 'Product updated successfully',
        'data' => $product
    ], 200);
}

public function destroy($id)
{
    $product = Product::find($id);

    if (!$product) {
        return response()->json([
            'success' => false,
            'message' => 'Product not found'
        ], 404);
    }

    if ($product->orderItems()->exists()) {
        return response()->json([
            'success' => false,
            'message' => 'Cannot delete product because it exists in orders'
        ], 409);
    }

    $product->delete();

    return response()->json([
        'success' => true,
        'message' => 'Product deleted successfully'
    ], 200);
}

public function customerIndex()
{
    $products = Product::with('category')
        ->where('status', true)
        ->whereHas('category', function ($query) {
            $query->where('status', true);
        })
        ->latest()
        ->get();

    return response()->json([
        'success' => true,
        'message' => 'Products retrieved successfully',
        'data' => $products
    ], 200);
}

public function customerShow($id)
{
    $product = Product::with('category')
        ->where('status', true)
        ->whereHas('category', function ($query) {
            $query->where('status', true);
        })
        ->find($id);

    if (!$product) {
        return response()->json([
            'success' => false,
            'message' => 'Product not found'
        ], 404);
    }

    return response()->json([
        'success' => true,
        'message' => 'Product retrieved successfully',
        'data' => $product
    ], 200);
}
}
