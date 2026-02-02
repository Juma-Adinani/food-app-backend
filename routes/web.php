<?php

use App\Http\Controllers\admin\AdminOwnerController;
use App\Http\Controllers\admin\AdminRestaurantController;
use App\Http\Controllers\auth\AuthController;
use App\Http\Controllers\CustomerFeedbackController;
use App\Http\Controllers\CustomerOrdersController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FoodMenuController;
use App\Http\Controllers\owners\OwnerWorkersController;
use Illuminate\Support\Facades\Route;
use SebastianBergmann\CodeCoverage\Report\Html\Dashboard;

Route::get('/home', function () {
    return redirect()->route('home');
});

Route::get('/change-password', [AuthController::class, 'changePassword'])->name('change-password');
Route::post('/change-password/action', [AuthController::class, 'changePasswordAction'])->name('change-password-action');

Route::middleware('guest')->group(function () {
    Route::prefix('/auth')->group(function () {
        Route::get('/login', [AuthController::class, 'login'])->name('login');
        Route::post('/login-user', [AuthController::class, 'loginAction'])->name('loginAction');
    });
});

Route::middleware('auth')->group(function () {
    Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/', [DashboardController::class, 'index'])->name('home');

    Route::prefix('/worker')->group(function () {
        Route::prefix('/menus')->group(function () {
            Route::get('/', [FoodMenuController::class, 'index'])->name('menus');
            Route::get('/add-menu', [FoodMenuController::class, 'addMenuForm'])->name('menus.form.add');
            Route::post('/add-menu-action', [FoodMenuController::class, 'addMenu'])->name('menus.add');
        });
    });

    Route::prefix('/owner')->group(function () {
        Route::prefix('/workers')->group(function () {
            Route::get('/', [OwnerWorkersController::class, 'index'])->name('owner.workers');
            Route::post('/add-worker', [OwnerWorkersController::class, 'addWorker'])->name('owner.workers.add');
            Route::post('/update-worker', [OwnerWorkersController::class, 'updateWorker'])->name('owner.workers.update');
            Route::post('/delete-worker', [OwnerWorkersController::class, 'deleteWorker'])->name('owner.workers.delete');
        });
    });

    Route::prefix('/admin')->group(function () {
        Route::prefix('/owners')->group(function () {
            Route::get('/', [AdminOwnerController::class, 'index'])->name('admin.owners');
            Route::post('/add-owner', [AdminOwnerController::class, 'addOwner'])->name('admin.owners.add');
            Route::post('/delete-owner', [AdminOwnerController::class, 'deleteOwner'])->name('admin.owners.delete');
            Route::post('/update-owner', [AdminOwnerController::class, 'updateOwner'])->name('admin.owners.update');
        });
        Route::prefix('/restaurants')->group(function () {
            Route::get('/', [AdminRestaurantController::class, 'index'])->name('admin.restaurants');
            Route::post('/add-restaurant', [AdminRestaurantController::class, 'addRestaurant'])->name('admin.restaurants.add');
            Route::post('/update-restaurant', [AdminRestaurantController::class, 'updateRestaurant'])->name('admin.restaurants.update');
            Route::post('/delete-restaurant', [AdminRestaurantController::class, 'deleteRestaurant'])->name('admin.restaurants.delete');
        });
        Route::get('/customer-feedback',[CustomerFeedbackController::class, 'index'])->name('admin.feedbacks');
    });

    Route::prefix('/orders')->group(function () {
        Route::get('/', [CustomerOrdersController::class, 'index'])->name('orders');
        Route::get('/detail/{orderId}', [CustomerOrdersController::class, 'orderDetail'])->name('orders.detail');
    });
});

//NOT FOUND ROUTES
Route::any(
    '{query}',
    function () {
        return view('errors.404');
    }
)->where('query', '.*');
