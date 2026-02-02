<?php

namespace App\Http\Controllers\auth;

use App\Http\Controllers\Controller;
use App\Models\Restaurant;
use App\Models\RestaurantWorker;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login()
    {
        return view('pages.auth.login');
    }

    public function loginAction(Request $request)
    {
        $request->validate([
            'email_or_phone' => 'required',
            'password' => 'required',
        ]);

        $fieldType = filter_var($request->email_or_phone, FILTER_VALIDATE_EMAIL) ? 'email' : 'phone';

        $credentials = [
            $fieldType => $request->email_or_phone,
            'password' => $request->password,
        ];

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            $authenticatedUser = Auth::user();

            session()->put([
                'id' => $authenticatedUser->id,
                'name' => $authenticatedUser->first_name . ' ' . $authenticatedUser->last_name,
                'roleId' => $authenticatedUser->role_id
            ]);

            if ($authenticatedUser->role_id != 1) {
                $restaurant = RestaurantWorker::where('user_id', $authenticatedUser->id)->with('restaurants')->first();
                session()->put([
                    'resId' => $restaurant->restaurant_id,
                    'role' => $authenticatedUser->role,
                    'resName' => $restaurant->restaurants->name
                ]);
            }

            return redirect()->route('home');
        } else {
            $errorMessage = __('auth.failed');

            return redirect()->back()->withInput()->with('error', $errorMessage);
        }
    }

    public function changePassword()
    {
        return view('pages.auth.changePassword');
    }

    public function changePasswordAction(Request $request)
    {
        $request->validate([
            'email_or_phone' => 'required',
            'password' => 'required'
        ]);

        $fieldType = filter_var($request->email_or_phone, FILTER_VALIDATE_EMAIL) ? 'email' : 'phone';

        $credentials = [
            $fieldType => $request->email_or_phone
        ];

        $user = User::where($fieldType, $credentials[$fieldType])->first();

        if ($user) {
            $user->password = Hash::make($request->input('password'));
            $user->save();
            return redirect()->route('login')->with('success', 'Password changed successfully!');
        } else {
            $errorMessage = 'Invalid email address or phone number';

            return redirect()->back()->withInput()->with('error', $errorMessage);
        }
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
