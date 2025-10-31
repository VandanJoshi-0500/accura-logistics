<?php

namespace App\Http\Controllers;

use Hash;
use Session;
use App\Models\RoleUser;
use App\Models\User;
use App\Models\Log;
use App\Models\Setting;
use Illuminate\Http\Request;

class HomeController extends Controller
{

    public function __construct() {
        $setting=Setting::first();
        $user = User::first();
        // $notification = $user->unreadNotifications;
        // view()->share('notifications', $notification);
        view()->share('setting', $setting);
    }

    public function dashboard()
    {
        return view('admin.dashboard');
    }


    public function lr()
    {
        return view('admin.lr');
    }

   



    public function driver()
    {
        return view('admin.driver.driver');
    }


    


    public function vendor()
    {
        return view('admin.vendor.vendor');
    }
    public function add_vendor()
    {
        return view('admin.vendor.add_vendor');
    }
    public function edit_vendor()
    {
        return view('admin.vendor.edit_vendor');
    }





    public function user()
    {
        return view('admin.user.user');
    }


    public function add_user()
    {
        return view('admin.user.add_user');
    }

    public function edit_user()
    {
        return view('admin.user.edit_user');
    }











    public function fleet()
    {
        return view('admin.fleet.fleet');
    }
    public function add_fleet()
    {
        return view('admin.fleet.add_fleet');
    }

    public function edit_fleet()
    {
        return view('admin.fleet.edit_fleet');
    }
}
