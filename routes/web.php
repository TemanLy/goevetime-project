<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\PasswordResetController;

Route::get('/', function () {
    return view('pages.index');
})->name('home');
Route::view('/login', 'auth.login')->name('login');
Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:5,1');
Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
Route::view('/register', 'auth.register')->name('register');
Route::post('/register', [RegisterController::class, 'store']);
Route::post('/forgot-password', [PasswordResetController::class, 'sendLink'])->middleware('throttle:5,1');
Route::post('/reset-password', [PasswordResetController::class, 'update']);
Route::view('/forgot-password', 'auth.lupa-password')->name('password.request');
Route::get('/reset-password/{token}', function (string $token) {
    return view('auth.reset-password', ['token' => $token]);
})->name('password.reset');