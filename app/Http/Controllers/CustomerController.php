<?php

namespace App\Http\Controllers;
use App\Models\Customer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(): JsonResponse
    {
        $customers = Customer::withCount('orders')
        ->latest()
        ->get();

        return response()->json([
            'success'=>true,
            'message'=>'Customers retrieved successfully.',
            'data'=>$customers
        ],200);
    }

   public function show($id): JsonResponse
{
    $customer = Customer::with([
        'orders.orderItems',
        'orders.orderItems.product',
        'orders.orderItems.productVariant',
    ])->find($id);

    if (!$customer) {
        return response()->json([
            'success' => false,
            'message' => 'Customer not found.',
        ], 404);
    }

    return response()->json([
        'success' => true,
        'message' => 'Customer details retrieved successfully.',
        'data' => $customer,
    ], 200);
}
}
