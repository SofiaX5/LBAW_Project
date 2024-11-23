<?php
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\UserController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;

use App\Http\Controllers\EventController;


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

Route::get('user/{id}/edit', [UserController::class, 'edit'])->name('editProfile');
Route::put('user/{id}', [UserController::class, 'update'])->name('updateProfile'); // ??????????????????????????????????????

Route::get('events/{id}', [EventController::class, 'show'])->name('event');
Route::get('events/{id}/edit', [EventController::class, 'edit'])->name('events.edit');
Route::put('events/{id}', [EventController::class, 'update'])->name('events.update');


Route::get('admin/{id}', [AdminController::class, 'show'])->name('admin_profile');
Route::get('admin/{id}/edit', [AdminController::class, 'edit'])->name('editAdminProfile');;
Route::post('admin/{id}', [AdminController::class, 'update']); 


Route::get('admin/user-accounts', [AdminUserController::class, 'index'])->name('admin.user-accounts.search');  
Route::get('admin/user-accounts/{id}', [AdminUserController::class, 'show'])->name('admin.user-accounts.view');  
Route::get('admin/user-accounts/{id}/edit', [AdminUserController::class, 'edit'])->name('admin.user-accounts.edit.form');  
Route::put('admin/user-accounts/{id}', [AdminUserController::class, 'update'])->name('admin.user-accounts.edit.action'); 
// Route::get('admin/user-accounts/create', [AdminUserController::class, 'create'])->name('admin.user-accounts.create.form');  
// Route::post('admin/user-accounts', [AdminUserController::class, 'store'])->name('admin.user-accounts.create.action');  

