<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Auth\LoginController;

Route::get('/', function () {
   return redirect('/login');
    //return view('welcome');
});

Auth::routes();

Route::get('/home', [HomeController::class, 'index'])->name('home');

Route::middleware(['auth'])->group(function () {

    Route::get('/admin-dashboard', [AdminController::class, 'index'])
    ->middleware('role:super_admin,admin') 
    ->name('admin.dashboard');

    Route::get('/user-dashboard', [AdminController::class, 'user'])
    ->middleware('role:user')
    ->name('user.dashboard');

    Route::get('/users/{user}/edit', [AdminController::class, 'editUser'])
    ->middleware('role:super_admin,admin')
    ->name('users.edit');

    Route::put('/users/{user}', [AdminController::class, 'updateUser'])
    ->middleware('role:super_admin,admin')
    ->name('users.update');

    // routes/web.php
    Route::delete('/users/{user}', [AdminController::class, 'destroyUser'])
    ->middleware('role:super_admin,admin')
    ->name('users.destroy');


    Route::get('/create-user', [AdminController::class, 'createUser'])
    ->middleware('role:super_admin,admin');

    Route::post('/store-user', [AdminController::class, 'storeUser'])
    ->middleware('role:super_admin,admin');
});

