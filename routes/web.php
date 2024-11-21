<?php
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\UserController;
use App\Http\Controllers\Admin\UserAccountController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;

Route::redirect('/', '/login');

// Authentication
Route::controller(LoginController::class)->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login.form'); 
    Route::post('/login', [LoginController::class, 'authenticate'])->name('login.action'); 
    Route::get('/logout', [LoginController::class, 'logout'])->name('logout');
});


Route::controller(RegisterController::class)->group(function () {
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register.form');
    Route::post('/register', [RegisterController::class, 'processRegistration'])->name('register.action');
});

Route::get('user/{id}', [UserController::class, 'show'])->name('profile');
Route::get('user/{id}/edit', [UserController::class, 'edit'])->name('editProfile');;
Route::post('user/{id}', [UserController::class, 'update']); // ??????????????????????????????????????

Route::get('admin/{id}', [UserAccountController::class, 'show'])->name('admin_profile');
Route::get('admin/user-accounts', [UserAccountController::class, 'index'])->name('admin.user-accounts.search');  
Route::get('admin/user-accounts/{id}', [UserAccountController::class, 'show'])->name('admin.user-accounts.view');  
Route::get('admin/user-accounts/{id}/edit', [UserAccountController::class, 'edit'])->name('admin.user-accounts.edit.form');  
Route::put('admin/user-accounts/{id}', [UserAccountController::class, 'update'])->name('admin.user-accounts.edit.action'); 
// Route::get('admin/user-accounts/create', [UserAccountController::class, 'create'])->name('admin.user-accounts.create.form');  
// Route::post('admin/user-accounts', [UserAccountController::class, 'store'])->name('admin.user-accounts.create.action');  


