<?php
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\UserController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\AdminEventController;
use App\Http\Controllers\Admin\AdminReportController;
use App\Http\Controllers\Admin\AdminTagController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\InviteController;
use App\Http\Controllers\MailController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\AjaxController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\StaticController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\GoogleController;
use App\Http\Controllers\RequestController;
use App\Http\Controllers\PollController;
use App\Http\Controllers\OptionController;
use App\Http\Controllers\TicketController;
use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\UserMiddleware;


Route::get('/', [HomeController::class, 'redirectBasedOnAuth']);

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

Route::get('/toSend', [MailController::class, 'toSend'])->name('email.send.form');
Route::post('/send', [MailController::class, 'send'])->name('email.send.action');
Route::get('/password/edit/{email}/{code}', [MailController::class, 'editPassword'])->name('password.edit');
Route::post('/password/update', [MailController::class, 'updatePassword'])->name('password.update');

Route::get('/home', [EventController::class, 'index'])->name('home');

// Static Pages
Route::get('/about_us', [StaticController::class, 'about_us'])->name('about_us');
Route::get('/contacts', [StaticController::class, 'contacts'])->name('contacts');

Route::middleware([UserMiddleware::class])->group(function () {
    // User
    Route::get('/users/{id}', [UserController::class, 'show'])->name('users.show');
    Route::get('/users/{id}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{id}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('users.destroy');
    Route::get('/users/{id}/myEvents', [UserController::class, 'myEvents'])->name('users.events');

    Route::post('/users/reportVerified', [UserController::class, 'reportVerified'])->name('users.reportVerified');
    Route::post('/users/{id}/report', [UserController::class, 'report'])->name('users.report');
    Route::get('/users/{id}/myEvents', [UserController::class, 'myEvents'])->name('users.events');
    Route::get('/user/notifications', [NotificationController::class, 'showUserNotifications'])->name('users.notifications');

    // Invites
    Route::get('/invites', [InviteController::class, 'getPending'])->name('invites.get_pending')->middleware('auth');
    Route::post('/invites', [InviteController::class, 'create'])->name('invites.send')->middleware('auth');
    Route::put('/invites/respond', [InviteController::class, 'respond'])->name('invites.respond')->middleware('auth');

    // Comments
    Route::post('/comments', [CommentController::class, 'store'])->name('comments.store');
    Route::put('/comments/{id}', [CommentController::class, 'update'])->name('comments.update');
    Route::delete('comments/{id}', [CommentController::class, 'destroy'])->name('comments.destroy');
    Route::get('/comments/{id}/vote', [CommentController::class, 'vote'])->name('comments.vote');
    Route::post('/comments/{id}/reply', [CommentController::class, 'reply'])->name('comments.reply');

    // Tickets
    Route::post('/tickets', [TicketController::class, 'store'])->name('tickets.store');
    Route::put('/tickets/refund', [TicketController::class, 'refund'])->name('tickets.refund');

    // Polls
    Route::post('/polls', [PollController::class, 'store'])->name('polls.store');
    Route::delete('/polls/{id}', [PollController::class, 'destroy'])->name('polls.destroy');
    Route::post('/polls/answer', [OptionController::class, 'answer'])->name('polls.answer');

    // Requests
    Route::get('/events/{id}/requests', [RequestController::class, 'getPending'])->name('requests.get_pending')->middleware('auth');
    Route::post('/requests', [RequestController::class, 'create'])->name('requests.send')->middleware('auth');
    Route::put('/requests/respond', [RequestController::class, 'respond'])->name('requests.respond')->middleware('auth');
});

Route::get('/blocked', [UserController::class, 'blocked'])->name('blocked');
Route::post('/blocked/appeal', [UserController::class, 'submitAppeal'])->name('user.appeal');


Route::get('/user/notifications', [NotificationController::class, 'showUserNotifications'])->name('users.notifications');
Route::post('/notification/event', [NotificationController::class, 'eventNotification']);



// Events
Route::post('/events/{id}/report', [EventController::class, 'report'])->name('events.report');

Route::get('/events/create', [EventController::class, 'create'])->name('events.create')->middleware('auth');
Route::post('/events', [EventController::class, 'store'])->name('events.store');
Route::get('/events/{id}', [EventController::class, 'show'])->name('events.show');
Route::get('/events/{id}/edit', [EventController::class, 'edit'])->name('events.edit');
Route::put('/events/{id}', [EventController::class, 'update'])->name('events.update');
Route::delete('/events/{id}', [EventController::class, 'destroy'])->name('events.destroy');

Route::get('/events/{id}/manage_attendees', [EventController::class, 'showAttendees'])->name('events.manage_attendees')->middleware('event.host');
Route::get('/events/{id}/manage_attendees/{attendee_id}', [EventController::class, 'removeAttendee'])->name('events.manage_attendees.remove');
Route::get('/events/{id}/attend/{user_id}', [EventController::class, 'changeAttendance'])->name('events.attend.update')->middleware('auth');
Route::get('/events/{id}/list_attendees', [EventController::class, 'showAttendeesList'])->name('events.list_attendees');

Route::get('/events/{id}/buy_ticket/{user_id}', [EventController::class, 'showBuyTicket'])->name('events.buyTicket');

Route::get('/search', [EventController::class, 'search'])->name('events.search');

// Admin
Route::middleware([AdminMiddleware::class])->group(function () {

    Route::prefix('/admin/tags')->group(function () {
        Route::get('/', [AdminTagController::class, 'index'])->name('admin.tags.index');
        Route::post('/', [AdminTagController::class, 'store'])->name('admin.tags.create');
        Route::delete('/{id}', [AdminTagController::class, 'destroy'])->name('admin.tags.delete');
    });
    
    Route::prefix('/admin/users')->group(function () {
        Route::get('/', [AdminUserController::class, 'index'])->name('admin.users.index');
        Route::get('/create', [AdminUserController::class, 'create'])->name('admin.users.create');    
        Route::post('/', [AdminUserController::class, 'store'])->name('admin.users.store');
        Route::get('/{id}', [AdminUserController::class, 'show'])->name('admin.users.show');
        Route::get('/{id}/edit', [AdminUserController::class, 'edit'])->name('admin.users.edit');
        Route::put('/{id}', [AdminUserController::class, 'update'])->name('admin.users.update');
        Route::put('/{id}/block', [AdminUserController::class, 'block'])->name('admin.users.block');
        Route::put('/{id}/unblock', [AdminUserController::class, 'unBlock'])->name('admin.users.unblock');        
        Route::delete('/{id}', [AdminUserController::class, 'destroy'])->name('admin.users.destroy');
    });
    
    Route::prefix('/admin/events')->group(function () {
        Route::get('/', [AdminEventController::class, 'index'])->name('admin.events.index');
        Route::get('/{id}', [AdminEventController::class, 'show'])->name('admin.events.show');
        Route::get('/{id}/edit', [AdminEventController::class, 'edit'])->name('admin.events.edit');
        Route::put('/{id}', [AdminEventController::class, 'update'])->name('admin.events.update');
        Route::delete('/{id}', [AdminEventController::class, 'destroy'])->name('admin.events.destroy');
        Route::put('/comments/{id}', [CommentController::class, 'update'])->name('admin.comments.update');
        Route::delete('comments/{id}', [CommentController::class, 'destroy'])->name('admin.comments.destroy');
        Route::delete('/polls/{id}', [PollController::class, 'destroy'])->name('admin.polls.destroy');
    });

    Route::prefix('/admin/reports')->group(function () {
        Route::get('/', [AdminReportController::class, 'index'])->name('admin.reports.index');        
        Route::get('/{id}', [AdminReportController::class, 'show'])->name('admin.reports.show');   
        Route::delete('/{id}/deleteEvent', [AdminReportController::class, 'updateDelEvent'])->name('admin.reports.updateDelEvent');
        Route::delete('/{id}/deleteUser', [AdminReportController::class, 'updateDelUser'])->name('admin.reports.updateDelUser');
        Route::put('/{id}/blockUser', [AdminReportController::class, 'updateBlockUser'])->name('admin.reports.updateBlockUser');
        Route::put('/{id}/unblockUser', [AdminReportController::class, 'updateUnblockUser'])->name('admin.reports.updateUnblockUser');
        Route::put('/{id}/VerifyUser', [AdminReportController::class, 'updateVerifyUser'])->name('admin.reports.updateVerifyUser');
        Route::put('/{id}/solveReport', [AdminReportController::class, 'updateSolveReport'])->name('admin.reports.updateSolveReport');

    });

    Route::prefix('/admin')->group(function () {
        Route::get('/{id}', [AdminController::class, 'show'])->name('admin.profile.show');
        Route::get('/{id}/edit', [AdminController::class, 'edit'])->name('admin.profile.edit');
        Route::put('/{id}', [AdminController::class, 'update'])->name('admin.profile.update');
    });
});



Route::controller(GoogleController::class)->group(function () {
    Route::get('auth/google', 'redirect')->name('google-auth');
    Route::get('auth/google/call-back', 'callbackGoogle')->name('google-call-back');
});

Route::post('/comments/{id}/reply', [CommentController::class, 'reply'])->name('comments.reply');
