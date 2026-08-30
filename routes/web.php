<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
})->name('index');//login page

Route::get('/signup', function() {
    return view('signup');
})->name('signup');

Route::post('/signup', [AuthController::class, 'signupPost'])->name('signupPost');

Route::post('/', [AuthController::class, 'loginPost'])->name('login.post');

//admin routes
Route::middleware('auth')->group(function(){
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');
    Route::get('/settings', [AdminController::class, 'settings'])->name('settings');
    Route::post('/settings', [AdminController::class, 'addSettings'])->name('addSettings');
    Route::get('/history', [AdminController::class, 'history'])->name('history');
});

//logout route
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');