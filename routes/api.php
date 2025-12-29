<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\CartController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\ReviewController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Public routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::get('/products', [ProductController::class, 'index']);
Route::get('/products/{product}', [ProductController::class, 'show']);
Route::get('/products/featured', [ProductController::class, 'featured']);
Route::get('/products/search', [ProductController::class, 'search']);

Route::get('/categories', [CategoryController::class, 'index']);
Route::get('/categories/{category}', [CategoryController::class, 'show']);
Route::get('/categories/{category}/products', [CategoryController::class, 'products']);

Route::get('/reviews/product/{product}', [ReviewController::class, 'productReviews']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    // Auth
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/auth/profile', [AuthController::class, 'profile']);
    Route::put('/auth/profile', [AuthController::class, 'updateProfile']);

    // Cart
    Route::get('/cart', [CartController::class, 'index']);
    Route::post('/cart/add', [CartController::class, 'addToCart']);
    Route::put('/cart/update', [CartController::class, 'updateCart']);
    Route::delete('/cart/remove/{product}', [CartController::class, 'removeFromCart']);
    Route::delete('/cart/clear', [CartController::class, 'clearCart']);

    // Orders
    Route::get('/orders', [OrderController::class, 'index']);
    Route::post('/orders', [OrderController::class, 'store']);
    Route::get('/orders/{order}', [OrderController::class, 'show']);
    Route::put('/orders/{order}/cancel', [OrderController::class, 'cancel']);

    // Reviews
    Route::post('/reviews', [ReviewController::class, 'store']);
    Route::get('/reviews/user', [ReviewController::class, 'userReviews']);
    Route::put('/reviews/{review}', [ReviewController::class, 'update']);
    Route::delete('/reviews/{review}', [ReviewController::class, 'destroy']);

    // Supplier routes
    Route::middleware('role:supplier')->group(function () {
        Route::get('/supplier/products', [ProductController::class, 'supplierProducts']);
        Route::post('/supplier/products', [ProductController::class, 'store']);
        Route::put('/supplier/products/{product}', [ProductController::class, 'update']);
        Route::delete('/supplier/products/{product}', [ProductController::class, 'destroy']);
        
        Route::get('/supplier/orders', [OrderController::class, 'supplierOrders']);
        Route::get('/supplier/stats', [OrderController::class, 'supplierStats']);
    });

    // Admin routes
    Route::middleware('role:admin')->group(function () {
        // Products management
        Route::post('/admin/products', [ProductController::class, 'store']);
        Route::put('/admin/products/{product}', [ProductController::class, 'update']);
        Route::delete('/admin/products/{product}', [ProductController::class, 'destroy']);
        
        // Categories management
        Route::post('/admin/categories', [CategoryController::class, 'store']);
        Route::put('/admin/categories/{category}', [CategoryController::class, 'update']);
        Route::delete('/admin/categories/{category}', [CategoryController::class, 'destroy']);
        
        // Orders management
        Route::get('/admin/orders', [OrderController::class, 'adminOrders']);
        Route::put('/admin/orders/{order}/status', [OrderController::class, 'updateStatus']);
        
        // Users management
        Route::get('/auth/users', [AuthController::class, 'users']);
        Route::put('/auth/users/{user}/role', [AuthController::class, 'updateRole']);
        Route::delete('/auth/users/{user}', [AuthController::class, 'deleteUser']);
        
        // Reviews management
        Route::put('/admin/reviews/{review}/approve', [ReviewController::class, 'approve']);
        Route::put('/admin/reviews/{review}/reject', [ReviewController::class, 'reject']);
        
        // Dashboard stats
        Route::get('/admin/stats', [OrderController::class, 'dashboardStats']);
    });
});
