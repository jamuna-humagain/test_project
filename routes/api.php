
<?php

use App\Http\Controllers\Api\AdminAuthController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\CustomerAuthController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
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

        Route::post('/register', [AdminAuthController::class, 'register']);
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

    });
});


Route::prefix('customer')->group(function () {

    
    Route::post('/register', [CustomerAuthController::class, 'register']);
    Route::post('/login', [CustomerAuthController::class, 'login']);
    Route::post('/forgot-password', [CustomerAuthController::class, 'forgotpassword']);
    Route::post('/reset-password', [CustomerAuthController::class, 'resetPassword']);

  
    Route::middleware(['auth:sanctum', 'customer'])->group(function () {

        Route::post('/logout', [CustomerAuthController::class, 'logout']);
        Route::put('/profile', [CustomerAuthController::class, 'updateProfile']);

      
        Route::get('/categories', [CategoryController::class, 'index']);
        Route::get('/categories/{id}', [CategoryController::class, 'show']);

      
        Route::get('/products', [ProductController::class, 'customerIndex']);
        Route::get('/products/{id}', [ProductController::class, 'customerShow']);

        Route::post('/orders', [OrderController::class, 'store']);

    });
});
