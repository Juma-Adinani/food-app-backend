<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use App\Models\Food;
use Illuminate\Http\Request;

class FoodMenuController extends Controller
{
    public function foodLists($id)
    {
        try {
            $restaurantId = $id;
            $foods = Food::where('restaurant_id', $restaurantId)->get();

            $data = [];

            foreach ($foods as $food) {
                $data[] = [
                    'id' => $food->id,
                    'name' => $food->name,
                    'description' => $food->description,
                    'quantity' => $food->quantity,
                    'price' => 'TZS' . number_format($food->price, 0),
                    'imageFormat' => $food->image_format,
                    'image' => $food->image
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
                'message' => 'There is an error: ' . $e->getMessage()
            ];
        }

        return response()->json($response);
    }

}
