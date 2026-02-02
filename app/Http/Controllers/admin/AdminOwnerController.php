<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Restaurant;
use App\Models\RestaurantWorker;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminOwnerController extends Controller
{
    public function index()
    {
        $owners = User::where('role', 'owner')->with('workers.restaurants')->get();
        $restaurants = Restaurant::all();
        return view('pages.admin.owners.index', compact('owners', 'restaurants'));
    }

    public function addOwner(Request $request)
    {
        $firstname = $request->input('firstname');
        $middlename = $request->input('middlename');
        $lastname = $request->input('lastname');
        $role = 'owner';
        $roleId = 2;
        $email = $request->input('email');
        $phone = $request->input('phone');
        $password = Hash::make('password123');
        $restaurantId = $request->input('restaurant');

        try {
            $user = new User();
            $user->first_name = $firstname;
            $user->middle_name = $middlename;
            $user->last_name = $lastname;
            $user->email = $email;
            $user->phone = $phone;
            $user->role_id = $roleId;
            $user->password = $password;
            $user->role = $role;

            if ($user->save()) {
                $owner = new RestaurantWorker();
                $owner->user_id = $user->id;
                $owner->restaurant_id = $restaurantId;

                if ($owner->save()) {
                    return redirect()->back()->with('success', 'Restaurant owner added successfully!');
                }
            }
            return redirect()->back()->with('error', 'Failed to save a user!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'There is an error: ' . $e->getMessage());
        }
    }

    public function deleteOwner(Request $request)
    {
        return $request->all();
    }

    public function updateOwner(Request $request)
    {
        $userId = $request->input('id');
        $firstname = $request->input('firstname');
        $middlename = $request->input('middlename');
        $lastname = $request->input('lastname');
        $role = 'owner';
        $roleId = 2;
        $email = $request->input('email');
        $phone = $request->input('phone');
        $password = Hash::make('password123');
        $restaurantId = $request->input('restaurant');

        try {
            $user = User::find($userId);
            $user->first_name = $firstname;
            $user->middle_name = $middlename;
            $user->last_name = $lastname;
            $user->email = $email;
            $user->phone = $phone;
            $user->role_id = $roleId;
            $user->password = $password;
            $user->role = $role;

            if ($user->save()) {
                $owner = RestaurantWorker::where('user_id', $userId)->first();
                $owner->user_id = $user->id;
                $owner->restaurant_id = $restaurantId;

                if ($owner->save()) {
                    return redirect()->back()->with('success', 'Restaurant owner Updated successfully!');
                }
            }
            return redirect()->back()->with('error', 'Failed to update a user!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'There is an error: ' . $e->getMessage());
        }
    }
}
