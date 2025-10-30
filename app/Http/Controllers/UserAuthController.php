<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Session;
use App\Models\RoleUser;
use App\Models\Log;
use App\Models\Setting;
use Illuminate\Auth\Events\PasswordReset;


class UserAuthController extends Controller
{
    public function __construct() {
        $setting=Setting::first();
        $user = User::first();
        // $notification = $user->unreadNotifications;
        // view()->share('notifications', $notification);
        view()->share('setting', $setting);
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required',
            'username' => 'required',
            'email' => 'required|email|unique:users,email',
            'phone_number' => 'required|string|unique:users,phone_number',
            'password' => 'required|min:6|confirmed'
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone_number' => $data['phone_number'],
            'username' => $data['username'],
            'password' => Hash::make($data['password']),
            'role' => 'user',
        ]);

        return response()->json([
            'token' => $user->createToken('user-token')->plainTextToken,
            'user' => $user
        ]);
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $user = User::where('email', $data['email'])->first();

        if (!$user || !Hash::check($data['password'], $user->password)) {
            return response()->json(['message' => 'Invalid credentials'], 401);
        }

        return response()->json([
            'token' => $user->createToken('user-token')->plainTextToken,
            'user' => $user
        ]);
    }




    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'User logged out successfully'
        ]);
    }



    function adminProfile(Request $request)
    {
        return response()->json([
            'admin' => $request->user()
        ]);
    }


    function userProfile(Request $request)
    {
        return response()->json([
            'user' => $request->user()
        ]);
    }
}
