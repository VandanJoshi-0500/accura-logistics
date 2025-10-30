<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Admin;
use App\Models\User;
use Session;
use App\Models\RoleUser;
use App\Models\Log;
use App\Models\Setting;
use Illuminate\Support\Facades\Hash;

class AdminAuthController extends Controller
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
            'role' => 'admin',
        ]);

        return response()->json([
            'token' => $user->createToken('admin-token')->plainTextToken,
            'admin' => $user
        ]);
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $admin = Admin::where('email', $data['email'])->first();

        if (!$admin || !Hash::check($data['password'], $admin->password)) {
            return response()->json(['message' => 'Invalid credentials'], 401);
        }

        return response()->json([
            'token' => $admin->createToken('admin-token')->plainTextToken,
            'admin' => $admin
        ]);
    }

    public function forgotPassword(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $admin = Admin::where('email', $request->email)->first();

        if (!$admin) {
            return response()->json(['message' => 'Admin not found'], 404);
        }

        // Add email logic here if needed
        return response()->json([
            'message' => 'Password reset link would be sent here.'
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Admin logged out successfully'
        ]);
    }
}
