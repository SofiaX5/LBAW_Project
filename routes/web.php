<?php
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\CardController;
use App\Http\Controllers\ItemController;

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;

use App\Http\Controllers\EventController;
use App\Http\Controllers\UserController;

Route::redirect('/', '/login');

// Authentication
Route::controller(LoginController::class)->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login.form'); 
    Route::post('/login', [LoginController::class, 'processLogin'])->name('login.action'); 
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
});

Route::controller(RegisterController::class)->group(function () {
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register.form');
    Route::post('/register', [RegisterController::class, 'processRegistration'])->name('register.action');
});

Route::get('user/{id}', [UserController::class, 'show'])->name('profile');
Route::get('user/{id}/edit', [UserController::class, 'edit'])->name('editProfile');;
Route::post('user/{id}', [UserController::class, 'update']); // ??????????????????????????????????????

Route::get('events/{id}', [EventController::class, 'show']);
