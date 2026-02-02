<?php

namespace App\Http\Controllers\Api\auth;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $validator = Validator::make($request->json()->all(), [
            'email' => 'required',
            'password' => 'required'
        ]);

        if ($validator->fails()) {
            if ($validator->fails()) {
                return response()->json([
                    'code' => 4001,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ]);
            }
        }

        try {
            $credentials = $request->json()->all();

            if (!Auth::attempt($credentials)) {
                $response = [
                    'code' => 4001,
                    'message' => 'Invalid credentials',
                ];
            } else {
                $user = User::where('email', $credentials['email'])->first();

                $response = [
                    'code' => 2001,
                    'message' => 'Login successfully',
                    'results' => $user,
                ];
            }
        } catch (\Exception $e) {
            $response = [
                'code' => 5001,
                'message' => $e->getMessage(),
            ];
        }

        return response()->json($response);
    }

    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'firstName' => 'required|string',
            'lastName' => 'required|string',
            'email' => 'required|email|unique:users,email',
            'phoneNumber' => 'required|unique:users,phone',
            'password' => 'required|string|min:6',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'code' => 4001,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ]);
        }

        try {
            $firstName = $request->json('firstName');
            $lastName = $request->json('lastName');
            $email = $request->json('email');
            $phone = $request->json('phoneNumber');
            $location = $request->json('location');
            $role = 3;
            $password = Hash::make($request->json('password'));

            $user = new User();
            $user->first_name = $firstName;
            $user->last_name = $lastName;
            $user->phone = $phone;
            $user->email = $email;
            $user->password = $password;
            $user->role_id = $role;

            if ($user->save()) {
                $response = [
                    'code' => 2001,
                    'status' => 'SUCCEESS',
                    'message' => 'Account created successfully!',
                    'results' => $user
                ];
            } else {
                $response = [
                    'code' => 5002,
                    'status' => 'FAILED',
                    'message' => 'Failed to create an account',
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

    public function getUserProfile($customerId)
    {
        try {
            $customer = User::find($customerId);
            if (!$customer) {
                $response = [
                    'code' => 4001,
                    'status' => 'SUCCESS',
                    'message' => 'Customer Not Found!',
                    'results' => []
                ];
            } else {
                $response = [
                    'code' => 2001,
                    'status' => 'SUCCESS',
                    'message' => 'User data retrieved successfully',
                    'results' => [
                        'name' => $customer->first_name . ' ' . $customer->last_name,
                        'email' => $customer->email,
                        'phone' => $customer->phone
                    ],
                ];
            }
        } catch (\Exception $e) {
            $response = [
                'code' => 5001,
                'status' => 'ERROR',
                'message' => 'Something Went Wrong!',
                'results' => []
            ];
        }

        return response()->json($response);
    }
}
