<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function showUserNotifications ()
    {
        $notifications = Notification::where('receiver_id', Auth::user()->id)
                                     ->get();
        return view('pages.notifications', ['notifications' => $notifications]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Notification $notification)
    {
        //
    }
}
