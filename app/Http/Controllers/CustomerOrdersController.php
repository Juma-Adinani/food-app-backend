<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\CustomerOrder;
use App\Models\Order;
use Illuminate\Http\Request;

class CustomerOrdersController extends Controller
{
    public function index()
    {
        $restaurantId = session('resId');
        $orders = CustomerOrder::with('customers')->where('restaurant_id', $restaurantId)->get();
        return view('pages.orders.index', compact('orders'));
    }

    public function orderDetail(Request $request, $orderId)
    {
        $orderDetails = Order::where('order_id', '#' . $orderId)->with('foods')->get();

        if ($orderDetails->isEmpty()) {
            return redirect()->route('orders');
        }

        $name = $request->query('name');
        $phone = $request->query('phone');
        $location = $request->query('location');

        $data = [
            'customerName' => $name,
            'customerPhone' => $phone,
            'customerLocation' => $location,
            'orderDetails' => $orderDetails
        ];

        return view('pages.orders.detail', compact('data'));
    }
}
