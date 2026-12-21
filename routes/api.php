
<?php

use App\Http\Controllers\Api\AdminAuthController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\CustomerAuthController;
use App\Http\Controllers\Admin\ProductAttributeController;
use App\Http\Controllers\Admin\AttributeValueController;
use App\Http\Controllers\Admin\ProductAttributeAssignmentController;
use App\Http\Controllers\Admin\ProductVariantController;
use App\Http\Controllers\Admin\ProductCustomFieldController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');




Route::prefix('admin')->group(function () {


    Route::post('/login', [AdminAuthController::class, 'login']);
    Route::post('/forgot-password', [AdminAuthController::class, 'forgotpassword']);
    Route::post('/reset-password', [AdminAuthController::class, 'resetPassword']);

    
    Route::middleware(['auth:sanctum', 'admin'])->group(function () {

        Route::post('/logout', [AdminAuthController::class, 'logout']);

        
        Route::get('/categories', [CategoryController::class, 'index']);
        Route::get('/categories/{id}', [CategoryController::class, 'show']);
        Route::post('/categories', [CategoryController::class, 'store']);
        Route::put('/categories/{id}', [CategoryController::class, 'update']);
        Route::delete('/categories/{id}', [CategoryController::class, 'destroy']);

        
        Route::get('/products', [ProductController::class, 'index']);
        Route::get('/products/{id}', [ProductController::class, 'show']);
        Route::post('/products', [ProductController::class, 'store']);
        Route::put('/products/{id}', [ProductController::class, 'update']);
        Route::delete('/products/{id}', [ProductController::class, 'destroy']);

        Route::get('/orders',[OrderController::class,'index']);
        Route::get('/orders/{id}',[OrderController::class,'show']);
        Route::post('/orders',[OrderController::class,'store']);
        Route::put('/orders/{id}',[OrderController::class,'update']);
        Route::delete('/orders/{id}',[OrderController::class,'destroy']);

        Route::get('/customers',[CustomerController::class,'index']);
        Route::get('/customers/{id}',[CustomerController::class,'show']);
        Route::post('/customers',[CustomerController::class,'store']);
        Route::put('/customers/{id}',[CustomerController::class,'update']);
        Route::delete('/customers/{id}',[CustomerController::class,'destroy']);

        Route::get('/dashboard',[DashboardController::class,'index']);
     

        
        Route::apiResource('/attributes', ProductAttributeController::class);

        // Route::get('/attributes',[ProductAttributeController::class,'index']);
        // Route::post('/attributes',[ProductAttributeController::class,'store']);
        // Route::get('/aattributes/{attribute}',[ProductAttributeController::class,'show']);
        // Route::put('/attributes/{attribute}',[ProductAttributeController::class,'update']);
        // Route::delete('/attributes/{attribute}',[ProductAttributeController::class,'destroy']);

        
        Route::get('/attributes/{attributeId}/values', [AttributeValueController::class, 'index']);
        Route::post('/attributes/{attributeId}/values', [AttributeValueController::class, 'store']);
        Route::get('/attributes/{attributeId}/values/{valueId}', [AttributeValueController::class, 'show']);
        Route::put('/attributes/{attributeId}/values/{valueId}', [AttributeValueController::class, 'update']);
        Route::delete('/attributes/{attributeId}/values/{valueId}', [AttributeValueController::class, 'destroy']);

       
        Route::get('/products/{productId}/attributes', [ProductAttributeAssignmentController::class, 'index']);
        Route::put('/products/{productId}/attributes', [ProductAttributeAssignmentController::class, 'sync']);

     
        Route::get('/products/{productId}/variants', [ProductVariantController::class, 'index']);
        Route::post('/products/{productId}/variants', [ProductVariantController::class, 'store']);
        Route::get('/products/{productId}/variants/{variantId}', [ProductVariantController::class, 'show']);
        Route::put('/products/{productId}/variants/{variantId}', [ProductVariantController::class, 'update']);
        Route::delete('/products/{productId}/variants/{variantId}', [ProductVariantController::class, 'destroy']);

        
        Route::get('/products/{productId}/custom-fields', [ProductCustomFieldController::class, 'index']);
        Route::post('/products/{productId}/custom-fields', [ProductCustomFieldController::class, 'store']);
        Route::get('/products/{productId}/custom-fields/{fieldId}', [ProductCustomFieldController::class, 'show']);
        Route::put('/products/{productId}/custom-fields/{fieldId}', [ProductCustomFieldController::class, 'update']);
        Route::delete('/products/{productId}/custom-fields/{fieldId}', [ProductCustomFieldController::class, 'destroy']);

      

    });
});




Route::prefix('customer')->group(function () {

    Route::post('/login',[CustomerAuthController::class,'login']);
    Route::post('/register', [CustomerAuthController::class, 'register']);
    Route::post('/forgot-password', [CustomerAuthController::class, 'forgotpassword']);
    Route::post('/reset-password', [CustomerAuthController::class, 'resetPassword']);

    Route::get('/categories',[CategoryController::class,'index']);
    Route::get('/products',[ProductController::class,'customerIndex']);

    
    Route::middleware(['auth:sanctum', 'customer'])->group(function () {

        Route::post('/logout', [CustomerAuthController::class, 'logout']);
        Route::put('/profile', [CustomerAuthController::class, 'updateProfile']);

        
        // Route::get('/categories', [CategoryController::class, 'index']);
        Route::get('/categories/{id}', [CategoryController::class, 'show']);

        
        // Route::get('/products', [ProductController::class, 'customerIndex']);
        Route::get('/products/{id}', [ProductController::class, 'customerShow']);

      
        Route::post('/orders', [OrderController::class, 'store']);

    });
});
