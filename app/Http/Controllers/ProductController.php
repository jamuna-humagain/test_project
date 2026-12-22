<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    
    public function index()
    {
        $products = Product::with([
            'category',
            'attributes.values',
            'variants.attributeValues.attribute',
            'customFields',
        ])->latest()->get();

        $products->each(function ($product) {
            $product->image_url = $product->image
            ? Storage::disk('s3')->temporaryUrl(
                $product->image,
                now()->addMinutes(30)
            )
            :null;
        });

        return response()->json([
            'success' => true,
            'message' => 'Products retrieved successfully',
            'data' => $products,
        ], 200);
    }

   
    public function show($id)
    {
        $product = Product::with([
            'category',
            'attributes.values',
            'variants.attributeValues.attribute',
            'customFields',
        ])->find($id);

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Product not found',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Product retrieved successfully',
            'data' => $product,
        ], 200);
    }

  
    public function store(StoreProductRequest $request)
    {
        $validated = $request->validated();

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')
                ->store('products', 'public');
        }

        $product = Product::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Product created successfully',
            'data' => $product->load('category'),
        ], 201);
    }

   
       public function update(UpdateProductRequest $request, $id)
    {
        $product = Product::find($id);

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Product not found',
            ], 404);
        }
      

        $validated = $request->validated();

        $oldImage = $product->image;
        $newImagePath = null;

        if($request->hasFile('image')) {
            $newImagePath = Storage::disk('s3')->putFile(
                'products',
                $request->file('image')
            );

            if(!$newImagePath) {
                return response()->json([
                    'success'=> false,
                    'message' => 'Image upload failed',
                ],500);
            }

            $validated['image'] = $newImagePath;
        }

        try{
            $product->update($validated);

            if($newImagePath && $oldImage){
                Storage::disk('s3')->delete($oldImage);
            }

            return response()->json([
                'success'=>true,
                'message'=>'Product updated successfully',
                'data'=>$product->fresh()->load('category'),
            ],200);
        } catch(\Throwable $e){
            if($newImagePath){
                Storage::disk('s3')->delete($newImagePath);
            }
            throw $e;
        }
    }

    
    public function destroy($id)
    {
        $product = Product::find($id);

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Product not found',
            ], 404);
        }

        if ($product->orderItems()->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete product because it exists in orders',
            ], 409);
        }

        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return response()->json([
            'success' => true,
            'message' => 'Product deleted successfully',
        ], 200);
    }

    
    public function customerIndex()
    {
        $products = Product::with([
            'category',
            'attributes.values',
            'variants' => function ($query) {
                $query->where('status', true)
                    ->with('attributeValues.attribute');
            },
            'customFields' => function ($query) {
                $query->where('status', true)
                    ->orderBy('sort_order');
            },
        ])
            ->where('status', true)
            ->whereHas('category', function ($query) {
                $query->where('status', true);
            })
            ->where(function ($query) {
                $query->whereDoesntHave('variants')
                    ->orWhereHas('variants', function ($variantQuery) {
                        $variantQuery->where('status', true);
                    });
            })
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Products retrieved successfully',
            'data' => $products,
        ], 200);
    }

    
    public function customerShow($id)
    {
        $product = Product::with([
            'category',
            'attributes.values',
            'variants' => function ($query) {
                $query->where('status', true)
                    ->with('attributeValues.attribute');
            },
            'customFields' => function ($query) {
                $query->where('status', true)
                    ->orderBy('sort_order');
            },
        ])
            ->where('status', true)
            ->whereHas('category', function ($query) {
                $query->where('status', true);
            })
            ->where(function ($query) {
                $query->whereDoesntHave('variants')
                    ->orWhereHas('variants', function ($variantQuery) {
                        $variantQuery->where('status', true);
                    });
            })
            ->find($id);

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Product not found',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Product retrieved successfully',
            'data' => $product,
        ], 200);
    }
}
