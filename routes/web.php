<?php
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\UserController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\AdminEventController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\InviteController;

use App\Http\Controllers\EventController;
use App\Http\Controllers\AjaxController;
use App\Http\Controllers\HomeController;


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

Route::get('/home', [HomeController::class, 'index'])->name('home');

Route::get('user/{id}', [UserController::class, 'show'])->name('profile');
Route::get('user/{id}/edit', [UserController::class, 'edit'])->name('editProfile');

Route::put('user/{id}', [UserController::class, 'update'])->name('updateProfile');
Route::delete('{id}', [UserController::class, 'destroy'])->name('deleteUser');

// Events
Route::get('/events/create', [EventController::class, 'create'])->name('events.create')->middleware('auth');
Route::post('/events', [EventController::class, 'store'])->name('events.store');

Route::get('events/{id}', [EventController::class, 'show'])->name('event');
Route::get('events/{id}/edit', [EventController::class, 'edit'])->name('events.edit');
Route::put('events/{id}', [EventController::class, 'update'])->name('events.update');
Route::delete('events/{id}', [EventController::class, 'destroy'])->name('events.destroy');

Route::get('events/{id}/manage_attendees', [EventController::class, 'showAttendees'])->name('events.manage_attendees')->middleware('event.host');
Route::get('events/{id}/manage_attendees/{attendee_id}', [EventController::class, 'removeAttendee'])->name('events.manage_attendees.remove');

Route::get('/user/{id}/myEvents', [UserController::class, 'myEvents'])->name('user.events');

Route::get('events/{id}/attend', [AjaxController::class, 'changeAttendance'])->name('events.attend.update');

Route::middleware('auth:admin')->group(function () {
    Route::get('admin/{id}', [AdminController::class, 'show'])->name('admin_profile');
    Route::get('admin/{id}/edit', [AdminController::class, 'edit'])->name('editAdminProfile');;
    Route::put('admin/{id}', [AdminController::class, 'update'])->name('updateAdminProfile');

    Route::prefix('admin_users')->group(function(){
        Route::get('/', [AdminUserController::class, 'index'])->name('showUsersAdmin');  
        Route::get('{id}', [AdminUserController::class, 'show'])->name('showUserAdmin');  
        Route::get('{id}/edit', [AdminUserController::class, 'edit'])->name('editUserAdmin');  
        Route::put('{id}', [AdminUserController::class, 'update'])->name('updateUserAdmin');
        Route::delete('{id}', [AdminUserController::class, 'destroy'])->name('deleteUserAdmin');
        // Route::get('admin/user-accounts/create', [AdminUserController::class, 'create'])->name('admin.user-accounts.create.form');  
        // Route::post('admin/user-accounts', [AdminUserController::class, 'store'])->name('admin.user-accounts.create.action'); 
    });
    Route::prefix('admin_events')->group(function(){
        Route::get('/', [AdminEventController::class, 'index'])->name('showEventsAdmin');  
        Route::get('/{id}', [AdminEventController::class, 'show'])->name('showEventAdmin');  
        Route::get('/{id}/edit', [AdminEventController::class, 'edit'])->name('editEventAdmin');  
        Route::put('/{id}', [AdminEventController::class, 'update'])->name('updateEventAdmin');
        Route::delete('{id}', [AdminUserController::class, 'destroy'])->name('deleteEventAdmin');
        // Route::get('admin/user-accounts/create', [AdminUserController::class, 'create'])->name('admin.user-accounts.create.form');  
        // Route::post('admin/user-accounts', [AdminUserController::class, 'store'])->name('admin.user-accounts.create.action'); 
    });
     
});

// Invites
Route::get('/invites', [InviteController::class, 'getPending'])->name('invites.get_pending')->middleware('auth');
Route::post('/invites', [InviteController::class, 'create'])->name('invites.send')->middleware('auth');
Route::put('/invites/respond', [InviteController::class, 'respond'])->name('invites.respond')->middleware('auth');


