<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Restaurant;
use Illuminate\Http\Request;

class RestaurantController extends Controller
{
    public function restaurantLists()
    {
        try {
            $restaurants = Restaurant::all();

            $data = [];

            foreach ($restaurants as $r) {
                $data[] = [
                    'id' => $r->id,
                    'name' => $r->name,
                    'address' => $r->address,
                    'location' => $r->location
                ];
            }

            $response = [
                'code' => 2001,
                'status' => 'SUCCESS',
                'message' => 'Successfully fetched',
                'results' => $data
            ];
        } catch (\Exception $e) {
            $response = [
                'code' => 5001,
                'status' => 'ERROR',
                'message' => 'There is an error: ' . $e->getMessage(),
            ];
        }

        return response()->json($response);
    }

    public function restaurantSearchList(Request $request)
    {
        try {
            $name = $request->json('name');
            $restaurants = Restaurant::where('name', 'LIKE', '%'.$name.'%')->orWhere('location', 'LIKE', '%'.$name.'%')->get();

            if ($restaurants->isEmpty()) {
                $response = [
                    'code' => 2000,
                    'status' => 'SUCCESS',
                    'message' => 'No Results Found',
                    'results' => []
                ];
                return;
            }

            $data = [];

            foreach ($restaurants as $r) {
                $data[] = [
                    'id' => $r->id,
                    'name' => $r->name,
                    'address' => $r->address,
                    'location' => $r->location
                ];
            }

            $response = [
                'code' => 2001,
                'status' => 'SUCCESS',
                'message' => 'Restaurant fetched successfully!',
                'results' => $data

            ];
        } catch (\Exception $e) {
            $response = [
                'code' => 5001,
                'status' => 'ERROR',
                'message' => 'Something went wrong! ' . $e->getMessage(),
                'results' => []
            ];
        }

        return response()->json($response);
    }
}
