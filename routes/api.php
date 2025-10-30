<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\UserAuthController;
use App\Http\Controllers\AdminAuthController;



// PUBLIC ROUTES
Route::prefix('user')->group(function () {
    Route::post('register', [UserAuthController::class, 'register']);
    Route::post('login', [UserAuthController::class, 'login']);
});

Route::prefix('admin')->group(function () {
    Route::post('register', [AdminAuthController::class, 'register']);
    Route::post('login', [AdminAuthController::class, 'login']);
    Route::post('forgot-password', [AdminAuthController::class, 'forgotPassword']);
});

// PROTECTED ROUTES
Route::middleware('auth:sanctum')->group(function () {

    // User-only route
    Route::get('/user/profile', [UserAuthController::class, 'userProfile']);
    Route::post('/user/logout', [UserAuthController::class, 'logout']);

    // Admin-only route
    Route::get('/admin/profile', [UserAuthController::class, 'adminProfile']);
    Route::post('/admin/logout', [AdminAuthController::class, 'logout']);

});


// User Routes
Route::get('/user-list', [UserController::class, 'listUser']);
// Route::post('/add-user', [UserController::class, 'addUser']);
Route::post('/update-user/{id}', [UserController::class, 'updateUser']);
Route::post('/delete-user/{id}', [UserController::class, 'deleteUser']);



// client routes
Route::get('/client-list', [ClientController::class, 'listClients']);
Route::post('/add_client', [ClientController::class, 'addClient']);
Route::post('/update_client/{id}', [ClientController::class, 'updateClient']);
Route::post('/delete-client/{id}', [ClientController::class, 'deleteClient']);
Route::get('/clients/export/csv', [ClientController::class, 'exportClientsCsv']);
Route::post('/clients/import/csv', [ClientController::class, 'importClientsCsv']);
