<?php

use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Bab 3: basic controller
Route::get('home', [HomeController::class, 'index'])->name('home');

// Bab 4: single action controller
Route::get('profile', ProfileController::class)->name('profile');

// Bab 5: resource controller (menghasilkan 7 route)
Route::resource('employees', EmployeeController::class);
