<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index(Request $request){
        $categories = Category::latest()->get();
        return response()->json([
            'success'=>true,
            'message'=>'Categories retrieved successfully',
            'data'=>$categories
        ],200);
    }

    public function show($id)
    {
        $category = Category::find($id);

        if(!$category){
            return response()->json([
                'success'=>false,
                'message'=>'Category not found'
            ],404);
        }

        return response()->json([
            'success'=>true,
            'message'=>'Category retrieved successfully',
            'data'=>$category
        ],200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'=>'required|string|max:255|unique:categories,name',
            'description'=>'sometimes|string|nullable',
            'status'=>'sometimes|boolean'
        ]);

        $category= Category::create($validated);

        return response()->json([
            'success'=>true,
            'message'=>'Category created successfully',
            'data'=>$category
        ],201);
    }

    public function update(Request $request,$id)
    {
        $category= Category::find($id);

        if(!$category){
            return response()->json([
                'success'=>false,
                'message'=>'Category not found'
            ],404);
        }

         $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255|unique:categories,name,' . $id,
            'description' => 'sometimes|nullable|string',
            'status' => 'sometimes|boolean'
        ]);

        $category->update($validated);

        return response()->json([
            'success'=>true,
            'message'=>'Category updated successfully',
            'data'=>$category
        ]);

    }

    public function destroy($id)
    {
        $category= Category::find($id);

        if(!$category){
            return response()->json([
                'success'=>true,
                'message'=>'Category not found'
            ]);
        }

     if ($category->products()->exists()) {
            return response()->json([
                'message' => 'Cannot delete category because products are associated with it.'
            ], 409);
        }

        $category->delete();

        return response()->json([
            'success'=>true,
            'message'=>'Category deleted successfully'
        ]); 
    }
}
