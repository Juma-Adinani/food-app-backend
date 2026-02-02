<?php

use App\Http\Controllers\Api\auth\AuthController;
use App\Http\Controllers\Api\CommentController;
use App\Http\Controllers\Api\CustomerOrdersController;
use App\Http\Controllers\Api\FoodMenuController;
use App\Http\Controllers\Api\RestaurantController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::prefix('/auth')->group(function () {
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/register', [AuthController::class, 'register']);
});

Route::get('/food/list/{id}', [FoodMenuController::class, 'foodLists']);
Route::get('/restaurant/list', [RestaurantController::class, 'restaurantLists']);
Route::post('/addToCart', [CustomerOrdersController::class, 'addToCart']);
Route::get('/cartList/{id}', [CustomerOrdersController::class, 'cartList']);
Route::post('/makeOrder', [CustomerOrdersController::class, 'makeOrder']);
Route::get('/order/list/{id}', [CustomerOrdersController::class, 'orderLists']);
Route::get('/user/profile/{id}', [AuthController::class, 'getUserProfile']);
Route::post('/sendComment', [CommentController::class, 'addComment']);
Route::post('/restaurant/search', [RestaurantController::class, 'restaurantSearchList']);
Route::post('/cancel/order', [CustomerOrdersController::class, 'cancelOrder']);
Route::get('/food/orders/{id}', [CustomerOrdersController::class, 'orderFoodLists']);
