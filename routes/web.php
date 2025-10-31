<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\admin\ClientController;
use App\Http\Controllers\admin\DriverController;
use App\Http\Controllers\admin\VendorController;
use App\Http\Controllers\admin\FleetController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\admin\AdminController;
use App\Http\Controllers\ProfileController;




// Authentication Routes
Route::get('/login', [AuthController::class, 'index'])->name('login');
Route::post('admin-login', [AuthController::class, 'adminLogin'])->name('admin_login');
Route::get('state-by-country/{id}',[UserController::class,'stateByCountry'])->name('stateByCountry');




Route::middleware(['auth'])->group(function () {
    // admin logout route
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');



    // serve user images to header (profile picture)
    Route::get('/user-images/{filename}', function ($filename) {
        $path = base_path('assets/settings/' . $filename);

        if (!file_exists($path)) {
            abort(404);
        }

        $mime = mime_content_type($path);
        return response()->file($path, ['Content-Type' => $mime]);
    })->where('filename', '.*');



    //Dashboard
    Route::get('/', function () {
        return view('admin.dashboard');
    });
    Route::get('/dashboard',  [HomeController::class,'dashboard'])->middleware('auth')->name('dashboard');
    Route::get('/lr-generation',  [HomeController::class,'lr'])->name('lr');


    // Client Routes
    Route::get('/client',[ClientController::class,'index'])->name('client');
    Route::get('/add-client',[ClientController::class,'create'])->name('add.client');
    Route::post('/client/store', [ClientController::class, 'store'])->name('client.store');
    Route::get('/client/edit/{id}', [ClientController::class, 'edit'])->name('edit.client');
    Route::post('/client/update/{id}', [ClientController::class, 'update'])->name('client.update');
    Route::get('/clients/data', [ClientController::class, 'getClients'])->name('clients.data');
    Route::delete('/clients/{id}', [ClientController::class, 'deleteClient'])->name('clients.delete');

    Route::get('/client/import',[ClientController::class, 'importClient'])->name('client.import');
    Route::post('/client/import-csv', [ClientController::class, 'importCsv'])->name('client.importCsv');
    Route::get('/client/export-csv', [ClientController::class, 'exportCsv'])->name('client.exportCsv');


    // Driver Routes
    Route::get('/driver',[DriverController::class,'index'])->name('driver');
    Route::get('/add-driver',[DriverController::class,'create'])->name('add.driver');
    Route::post('/driver/store', [DriverController::class, 'store'])->name('driver.store');
    Route::get('/driver/edit/{id}', [DriverController::class, 'edit'])->name('edit.driver');
    Route::post('/driver/update/{id}', [DriverController::class, 'update'])->name('driver.update');
    Route::get('/drivers/data', [DriverController::class, 'getDrivers'])->name('drivers.data');
    Route::delete('/drivers/{id}', [DriverController::class, 'deleteDriver'])->name('drivers.delete');

    Route::get('/driver/import',[DriverController::class, 'importDriver'])->name('driver.import');
    Route::post('/driver/import-csv', [DriverController::class, 'importCsv'])->name('driver.importCsv');
    Route::get('/driver/export-csv', [DriverController::class, 'exportCsv'])->name('driver.exportCsv');


    // Vendor Routes
    Route::get('/vendor-1',[VendorController::class,'vendor'])->name('vendor');
    Route::get('/add-vendor',[VendorController::class,'create'])->name('add.vendor');
    Route::post('/vendor/store', [VendorController::class, 'store'])->name('vendor.store');
    Route::get('/edit-vendor/{id}', [VendorController::class,'edit'])->name('edit.vendor');
    Route::post('/vendor/update/{id}', [VendorController::class, 'update'])->name('vendor.update');
    Route::get('/vendors/data', [VendorController::class, 'getVendors'])->name('vendors.data');
    Route::delete('/vendors/{id}', [VendorController::class, 'deleteVendor'])->name('vendors.delete');


    // Fleet Routes
    Route::get('/fleet',[FleetController::class,'fleet'])->name('fleet');
    Route::get('/add-fleet',[FleetController::class,'create'])->name('add.fleet');
    Route::post('/fleet/store', [FleetController::class, 'store'])->name('fleet.store');
    Route::get('/edit-fleet/{id}',[FleetController::class,'edit'])->name('edit.fleet');
    Route::post('/fleet/update/{id}', [FleetController::class, 'update'])->name('fleet.update');
    Route::get('/fleets/data', [FleetController::class, 'getFleets'])->name('fleets.data');
    Route::delete('/fleets/{id}', [FleetController::class, 'deleteFleet'])->name('fleets.delete');


    // User management
    Route::get('/user', [UserController::class, 'user'])->name('user');
    Route::get('/user/create', [UserController::class, 'create'])->name('user.create');
    Route::post('/user/store', [UserController::class, 'store'])->name('user.store');
    Route::get('/user/{id}/edit', [UserController::class, 'edit'])->name('user.edit');
    Route::put('/user/{id}', [UserController::class, 'update'])->name('user.update');
    Route::get('/users/data', [UserController::class, 'getUsers'])->name('users.data');
    Route::delete('/users/{id}', [UserController::class, 'deleteUser'])->name('users.delete');
    

    //Admin Profile
    Route::get('admin/profile/edit-profile', [AdminController::class, 'edit_profile'])->name('admin.edit.profile');
    Route::post('admin/save-profile', [ProfileController::class, 'save_profile'])->name('save.profile');
    Route::get('admin/profile/view-profile', [AdminController::class, 'view_profile'])->name('admin.view.profile');
    Route::post('change-password', [ProfileController::class,'change_password'])->name('admin.change.password');

    //Admin Setting
    Route::get('admin/settings', [SettingController::class, 'settings'])->name('admin.settings');
    Route::get('admin/general-settings', [SettingController::class, 'settings'])->name('admin.general_setting');
    Route::post('admin/save-general-setting', [SettingController::class, 'save_general_setting'])->name('save_general_settings');
    Route::get('admin/company-settings', [SettingController::class, 'company_settings'])->name('admin.company_settings');
    Route::post('admin/save-company-setting', [SettingController::class, 'save_company_setting'])->name('save_company_settings');
    Route::get('admin/email-settings', [SettingController::class, 'email_settings'])->name('admin.email_setting');
    Route::post('admin/save-email-setting', [SettingController::class, 'save_email_setting'])->name('save_email_settings');

    //Logs
    Route::get('admin/logs', [AdminController::class, 'logs'])->name('admin.logs');

});










