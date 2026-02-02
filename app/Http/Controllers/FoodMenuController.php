<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Food;
use App\Models\RestaurantWorker;
use Illuminate\Http\Request;

class FoodMenuController extends Controller
{
    public function index()
    {
        $foods = Food::where('restaurant_id', session('resId'))->get();

        return view('pages.menus.index', compact('foods'));
    }

    public function addMenuForm()
    {
        $categories = Category::all();
        return view('pages.menus.add_menu_form', compact('categories'));
    }

    public function addMenu(Request $request)
    {
        try {
            $name = $request->input('name');
            $description = $request->input('description');
            // $quantity = $request->input('quantity');
            $price = $request->input('price');
            $type = $request->input('type');
            $file = $request->file('file');
            $restaurantId = session('resId');
            $userId = session('id');

            $worker = RestaurantWorker::where('user_id', $userId)->first();

            $fileData = $file->get();
            $fileBase64 = base64_encode($fileData);
            $fileName = $file->getClientOriginalName();
            $fileExtension = $file->getClientOriginalExtension();

            $food = new Food();
            $food->name = $name;
            $food->description = $description;
            // $food->quantity = $quantity;
            $food->price = $price;
            $food->category_id = $type;
            $food->image = $fileBase64;
            $food->image_format = $fileExtension;
            $food->restaurant_id = $restaurantId;
            $food->restaurant_worker_id = $worker->id;

            if ($food->save()) {
                return redirect()->back()->with('success', 'Food saved successfully!');
            }

            return redirect()->back()->withInput()->with('error', ' failed to save food');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'TECHNICAL ERROR: ' . $e->getMessage());
        }
    }
}
