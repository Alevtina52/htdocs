<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/works', function () {
    return view('works');
})->name('works');

Route::get('/services', function () {
    return view('services');
})->name('services');

Route::get('/register', function () {
    return view('register');
})->name('register');

Route::get('/promotions', function () {
    return view('promotions');
})->name('promotions');

Route::get('/profile', function () {
    return view('profile');
})->name('profile');

Route::get('/login', function () {
    return view('login');
})->name('login');

Route::get('/contacts', function () {
    return view('contacts');
})->name('contacts');

Route::get('/confirm', function () {
    return view('confirm');
})->name('confirm');

Route::get('/booking', function () {
    return view('booking');
})->name('booking');

Route::get('/auth', function () {
    return view('auth');
})->name('auth');

Route::get('/about', function () {
    return view('about');
})->name('about');

// Регистрация
Route::get('/register', [App\Http\Controllers\AuthController::class, 'showRegister']);
Route::post('/register', [App\Http\Controllers\AuthController::class, 'register']);

// Вход
Route::get('/login', [App\Http\Controllers\AuthController::class, 'showLogin']);
Route::post('/login', [App\Http\Controllers\AuthController::class, 'login']);
Route::get('/logout', [App\Http\Controllers\AuthController::class, 'logout']);

// Профиль после входа (Профиль только для авторизованных)
Route::get('/profile', [App\Http\Controllers\AuthController::class, 'profile'])->middleware('auth');


