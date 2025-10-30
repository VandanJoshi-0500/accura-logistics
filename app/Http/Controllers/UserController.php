<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Session;
use App\Models\RoleUser;
use App\Models\Log;
use App\Models\Setting;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{

    public function __construct() {
        $setting=Setting::first();
        $user = User::first();
        // $notification = $user->unreadNotifications;
        // view()->share('notifications', $notification);
        view()->share('setting', $setting);
    }

    public function user()
    {
        $users = User::all();
        return view('admin.user.user', compact('users'));
    }


    public function getUsers(Request $request)
    {
        $users = User::select(['id', 'username', 'email', 'phone_number', 'active'])->get();
        return response()->json(['data' => $users]);
    }

    public function deleteUser($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return response()->json(['success' => true, 'message' => 'User deleted successfully.']);
    }



    public function create()
    {
        return view('admin.user.add_user');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone_number' => 'required|string|max:15',
            'username' => 'required|string|max:255|unique:users,username',
            'password' => 'required|confirmed|min:6',
            'role' => 'required|string',
        ]);

        User::create([
            'name' => $validated['name'],
            'phone_number' => $validated['phone_number'],
            'email' => $validated['email'],
            'username' => $validated['username'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
        ]);

        return redirect()->route('user')->with('success', 'User created successfully!');
    }



    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('admin.user.edit_user', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone_number' => 'required|string|max:15',
            'email' => 'required|email|unique:users,email,' . $id,
            'username' => 'required|string|max:255|unique:users,username,' . $id,
            'password' => 'nullable|confirmed|min:6',
            'role' => 'required|string',
        ]);

        $user->name = $validated['name'];
        $user->phone_number = $validated['phone_number'];
        $user->email = $validated['email'];
        $user->username = $validated['username'];
        $user->role = $validated['role'];

        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return redirect()->route('user')->with('success', 'User updated successfully!');
    }
}
