<?php

namespace App\Http\Controllers\owners;

use App\Http\Controllers\Controller;
use App\Models\RestaurantWorker;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class OwnerWorkersController extends Controller
{
    public function index()
    {
        $workers = User::where('role_id', session('roleId'))->where('role', 'worker')->whereHas('workers', function ($query) {
            $query->where('restaurant_id', session('resId'));
        })->get();

        return view('pages.owners.workers.index', compact('workers'));
    }

    public function addWorker(Request $request)
    {
        $firstname = $request->input('firstname');
        $middlename = $request->input('middlename');
        $lastname = $request->input('lastname');
        $role = 'worker';
        $roleId = 2;
        $email = $request->input('email');
        $phone = $request->input('phone');
        $password = Hash::make('password123');
        $restaurantId = session('resId');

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
                $worker = new RestaurantWorker();
                $worker->user_id = $user->id;
                $worker->restaurant_id = $restaurantId;

                if ($worker->save()) {
                    return redirect()->back()->with('success', 'Restaurant Employee added successfully!');
                }
            }
            return redirect()->back()->with('error', 'Failed to save a user!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'There is an error: ' . $e->getMessage());
        }
    }

    public function updateWorker(Request $request)
    {
        $userId = $request->input('id');
        $firstname = $request->input('firstname');
        $middlename = $request->input('middlename');
        $lastname = $request->input('lastname');
        $role = 'worker';
        $roleId = 2;
        $email = $request->input('email');
        $phone = $request->input('phone');
        $password = Hash::make('password123');
        $restaurantId = session('resId');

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
                $worker = RestaurantWorker::where('user_id', $userId)->first();
                $worker->user_id = $user->id;
                $worker->restaurant_id = $restaurantId;

                if ($worker->save()) {
                    return redirect()->back()->with('success', 'Restaurant Employee Updated successfully!');
                }
            }
            return redirect()->back()->with('error', 'Failed to update a user!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'There is an error: ' . $e->getMessage());
        }
    }

    public function deleteWorker(Request $request)
    {
        return $request->all();
    }
}
