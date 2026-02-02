<?php

namespace App\Http\Controllers;

use App\Models\CustomerOrder;
use App\Models\Food;
use App\Models\Restaurant;
use App\Models\RestaurantWorker;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $dashboards = [];

        if (session('roleId') == 1) {
            $totalOwners = User::where('role', 'owner')->count();
            $totalRestaurants = Restaurant::count();
            $dashboards = [
                // ['image' => 'online-order-1', 'total' => 67, 'title' => 'Total Order'],
                ['image' => 'online-order-2', 'total' => $totalRestaurants, 'title' => 'Restaurants'],
                ['image' => 'online-order-3', 'total' => $totalOwners, 'title' => 'Restaurant Owners'],
            ];
        }

        if (session('roleId') == 2) {
            $restaurantId = session('resId');
            $totalOrders = CustomerOrder::where('restaurant_id', $restaurantId)->count();

            if (session('role') == 'worker') {
                $totalFood = Food::where('restaurant_id', $restaurantId)->count();
                $dashboards = [
                    ['image' => 'online-order-1', 'total' => $totalOrders, 'title' => 'Total Order'],
                    ['image' => 'online-order-1', 'total' => $totalFood, 'title' => 'Menus uploaded'],
                ];
            } else {
                $totalWorker = RestaurantWorker::where('restaurant_id', $restaurantId)->whereHas('users', function ($query) {
                    $query->where('role', 'worker');
                })->count();
                $custOrders = CustomerOrder::where('restaurant_id', session('resId'))->get();
                $totalRevenue = 0;
                foreach ($custOrders as $ord) {
                    $totalRevenue += $ord->ordered_price;
                }
                $dashboards = [
                    ['image' => 'online-order-1', 'total' => $totalOrders, 'title' => 'Total Order'],
                    ['image' => 'online-order-1', 'total' => $totalWorker, 'title' => 'Employees'],
                    ['image' => 'online-order-4', 'total' => number_format($totalRevenue), 'title' => 'Total Revenue (Tzs)']
                ];
            }
        }

        return view('index', compact('dashboards'));
    }
}
