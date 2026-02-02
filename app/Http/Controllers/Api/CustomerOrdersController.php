<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\CustomerOrder;
use App\Models\Food;
use App\Models\Order;
use App\Models\Payment;
use App\Models\User;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class CustomerOrdersController extends Controller
{
    public function addToCart(Request $request)
    {
        $validator = Validator::make($request->json()->all(), [
            'foodId' => 'required|integer',
            'customerId' => 'required|integer',
        ]);

        if ($validator->fails()) {
            $response = [
                'code' => 4001,
                'status' => 'ERROR',
                'message' => 'Validation fails',
                'results' => $validator->errors()->all()
            ];

            return response()->json($response, 400);
        }

        try {
            $foodId = $request->json('foodId');
            $customerId = $request->json('customerId');

            $food = Food::find($foodId);
            $customer = User::find($customerId);

            if (!$food) {
                throw new \Exception('Food not found');
            }

            if (!$customer) {
                throw new \Exception('Customer not found');
            }

            $cart = new Cart();
            $cart->food_id = $foodId;
            $cart->user_id = $customerId;

            if ($cart->save()) {
                $response = [
                    'code' => 2001,
                    'status' => 'SUCCESS',
                    'message' => 'Added to cart',
                    'results' => $cart
                ];
            } else {
                throw new \Exception('Failed to save to cart');
            }
        } catch (\Exception $e) {
            $response = [
                'code' => 5001,
                'status' => 'ERROR',
                'message' => 'There is an error: ' . $e->getMessage(),
                'results' => null
            ];
            return response()->json($response, 500);
        }
        return response()->json($response);
    }

    public function cartList($customerId)
    {

        try {
            $customer = User::find($customerId);
            if (!$customer) {
                throw new Exception('Customer not found');
            }
            $cartLists = [];
            $carts = Cart::whereHas('users', function ($query) use ($customerId) {
                $query->where('id', $customerId);
            })->with(['users', 'foods'])->get();

            foreach ($carts as $cart) {
                $cartLists[] = [
                    'cartId' => $cart->id,
                    'customerId' => $customerId,
                    'foodName' => $cart->foods->name,
                    'foodId' => $cart->foods->id,
                    'foodDescription' => Str::limit($cart->foods->description ?? 'Delicious food', 15),
                    'foodPrice' => $cart->foods->price,
                    'quantity' => 1,
                    'imageFormat' => $cart->foods->image_format,
                    'image' => $cart->foods->image
                ];
            }

            $response = [
                'code' => 2001,
                'status' => 'SUCCESS',
                'message' => 'Cart retrieved successfully!',
                'results' => $cartLists
            ];
        } catch (Exception $e) {
            $response = [
                'code' => 5001,
                'status' => 'ERROR',
                'message' => 'There is an error: ' . $e->getMessage(),
                'results' => []
            ];
        }

        return response()->json($response);
    }

    public function makeOrder(Request $request)
    {
        try {
            // Extracting user data from the request
            $customerId = $request->json('userId');
            $location = $request->json('location');
            $orderedPrice = $request->json('totalPrice');
            $foodItems = $request->json('foodItems');
            $deliveryMethod = $request->json('deliveryMethod');
            $phoneNumber = $request->json('phoneNumber');

            if (!is_array($foodItems) || count($foodItems) == 0) {
                return response()->json([
                    'code' => 4001,
                    'status' => 'ERROR',
                    'message' => 'No food items provided',
                    'results' => null
                ], 400);
            }

            DB::beginTransaction();

            $cart = Cart::where('user_id', $customerId);

            $orderId = rand(0000000, 1000000);

            $foodIdFromCart = $cart->first()->value('food_id');
            $restaurantId = Food::where('id', $foodIdFromCart)->first()->value('restaurant_id');

            try {
                foreach ($foodItems as $item) {
                    if (isset($item['foodId']) && isset($item['quantity'])) {
                        $order = new Order();
                        $order->order_id = $orderId;
                        $order->food_id = $item['foodId'];
                        $order->quantity = $item['quantity'];
                        $order->save();
                    }
                }

                $customerOrder = CustomerOrder::create([
                    'order_id' => $orderId,
                    'user_id' => $customerId,
                    'ordered_price' => $orderedPrice,
                    'restaurant_id' => $restaurantId,
                    'location' => $location,
                    'delivery_method' => $deliveryMethod,
                    'payment_status' => 'paid'
                ]);

                Payment::create([
                    'amount_paid' => $orderedPrice,
                    'customer_order_id' => $customerOrder->id
                ]);

                DB::commit();

                $response = [
                    'code' => 2001,
                    'status' => 'SUCCESS',
                    'message' => 'Successfully ordered',
                    'results' => $customerOrder
                ];

                Cart::where('user_id', $customerId)->delete();
            } catch (\Exception $e) {
                DB::rollback();
                Log::error('Order Creation Failed', ['error' => $e->getMessage()]);

                $response = [
                    'code' => 5001,
                    'status' => 'ERROR',
                    'message' => 'There is an error: ' . $e->getMessage(),
                    'results' => null
                ];
            }
        } catch (\Exception $e) {
            Log::error('Validation Error', ['error' => $e->getMessage()]);

            $response = [
                'code' => 5001,
                'status' => 'ERROR',
                'message' => 'Validation error: ' . $e->getMessage(),
                'results' => null
            ];
        }

        return response()->json($response);
    }

    public function orderLists($customerId)
    {
        try {
            $customer = User::find($customerId);
            if (!$customer) {
                throw new Exception('Customer not found');
            }
            $orders = CustomerOrder::with('restaurants')->where('user_id', $customerId)->orderBy('id', 'ASC')->get();
            $data = [];
            if (!$orders->isEmpty()) {

                foreach ($orders as $order) {
                    $data[] = [
                        'orderId' => $order->order_id,
                        'orderedPrice' => $order->ordered_price,
                        'restaurant' => $order->restaurants->name,
                        'method' => $order->delivery_method,
                        'date' => Carbon::parse($order->created_at)->format('d F Y')
                    ];
                }

                $response = [
                    'code' => 2001,
                    'status' => 'SUCCESS',
                    'message' => 'Order retrieved successfully!',
                    'results' => $data
                ];
            } else {
                $response = [
                    'code' => 4001,
                    'status' => 'SUCCESS',
                    'message' => 'No available orders',
                    'results' => []
                ];
            }
        } catch (\Exception $e) {
            $response = [
                'code' => 5001,
                'status' => 'ERROR',
                'message' => 'There is an error: ' . $e->getMessage(),
                'results' => []
            ];
        }

        return response()->json($response);
    }

    public function cancelOrder(Request $request)
    {
        try {
            $orderId = $request->json('orderId');

            $customerOrder = CustomerOrder::where('order_id', $orderId);
            $payment = Payment::where('customer_order_id', $customerOrder->first()->id);
            $order = Order::where('order_id', $orderId);


            if ($order->delete() && $payment->delete() && $customerOrder->delete()) {
                $response = [
                    'code' => 2001,
                    'status' => 'SUCCESS',
                    'message' => 'Order removed successfully!',
                    'results' => []
                ];
            } else {
                $response = [
                    'code' => 2000,
                    'status' => 'FAILED',
                    'message' => 'Failed to cancel order, Order not found!',
                    'results' => []
                ];
            }
        } catch (Exception $e) {
            $response = [
                'code' => 5001,
                'status' => 'ERROR',
                'message' => 'Something went wrong!' . $e->getMessage(),
                'results' => []
            ];
        }

        return response()->json($response);
    }

    public function orderFoodLists($orderId)
    {
        try {
            $orders = Order::where('order_id', $orderId)->with('foods')->get();

            if ($orders) {

                $data = [];

                foreach ($orders as $order) {
                    $data[] = [
                        'orderId' => $order->order_id,
                        'foodName' => $order->foods->name,
                        'quantity' => $order->quantity,
                        'totalprice' => number_format($order->quantity * $order->foods->price),
                        'orderDate' => Carbon::parse($order->created_at)->format('d F Y, H:i:s'),
                        'imageFormat' => $order->foods->image_format,
                        'image' => $order->foods->image
                    ];
                }

                $response = [
                    'code' => 2001,
                    'status' => 'SUCCESS',
                    'message' => 'Fetched successfully!',
                    'results' => $data
                ];
            } else {
                $response = [
                    'code' => 4001,
                    'status' => 'FAILED',
                    'message' => 'EMPTY',
                    'results' => []
                ];
            }
        } catch (\Exception $e) {
            $response = [
                'code' => 5001,
                'status' => 'ERROR',
                'message' => 'Something went wrong!' . $e->getMessage()
            ];
        }

        return response()->json($response);
    }
}
