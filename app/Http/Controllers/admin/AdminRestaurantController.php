<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Restaurant;
use Illuminate\Http\Request;

class AdminRestaurantController extends Controller
{
    public function index()
    {
        $restaurants = Restaurant::all();
        return view('pages.admin.restaurants.index', compact('restaurants'));
    }

    public function addRestaurant(Request $request)
    {
        $name = $request->input('name');
        $address = $request->input('address');
        $location = $request->input('location');

        $restaurant = new Restaurant();
        $restaurant->name = $name;
        $restaurant->location = $location;
        $restaurant->address  = $address;

        if ($restaurant->save()) {
            // In your controller method for adding a restaurant
            return response()->json([
                'success' => true,
                'restaurant' => [
                    'id' => $restaurant->id,
                    'name' => $restaurant->name
                ]
            ]);

            // return redirect()->back()->with('success', 'Restaurant added successfuly!');
        }
        return redirect()->back()->with('error', 'Failed to save restaurant');
    }

    public function updateRestaurant(Request $request)
    {
        $name = $request->input('name');
        $address = $request->input('address');
        $location = $request->input('location');

        $restaurant = Restaurant::find($request->input('id'));
        $restaurant->name = $name;
        $restaurant->location = $location;
        $restaurant->address  = $address;

        if ($restaurant->save()) {
            return redirect()->back()->with('success', 'Restaurant updated successfuly!');
        }
        return redirect()->back()->with('error', 'Failed to update restaurant');
    }

    public function deleteRestaurant(Request $request)
    {
        return $request->all();
    }
}
