<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Event;
use App\Models\Notification;
use App\Events\EventNotif;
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

    function eventNotification(Request $request) {
        event(new EventNotif($request->data));
    }

    public function checkAndCreate()
    {
        //
        $now = now();
        $nextHour = now()->addDay();
        //$nextHour = now()->addHour();
        $oneMinute = $nextHour->copy()->addMinute();

        $events = Event::where('date_time', '>', $nextHour)
                    ->where('date_time', '<=', $oneMinute)
                    ->get();

        foreach ($events as $event) {
            foreach($event->attendees as $attendee) {
                $notif = Notification::create([
                    'content' => "This event is starting in an hour!",
                    'date_time' => $now,
                    'type' => 'Event',
                    'event_id' => $event->id,
                    'receiver_id' => $attendee->id,
                ]);
                
                event(new EventNotif($notif->content));
                /* Isto não funciona aqui, não sei como resolver
                if (Auth::check()) {
                    dump($notif->receiver_id);
                    dump(Auth::user()->id);
                    if ($notif->receiver_id == Auth::user()->id) {
                        
                    }
                }
                */
            }
        }
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Notification $notification)
    {
        //
    }
}
