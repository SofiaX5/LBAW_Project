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
    function eventNotification(Request $request) {
        event(new EventNotif($request->data));
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function checkAndCreate()
    {
        $now = now();
        $nextHour = now()->addDay();
        $oneMinute = $nextHour->copy()->addMinute(15);
        //$nextHour = now()->addHour();
        //$oneMinute = $now->copy()->addMinute();

        $events = Event::where('date_time', '>', $nextHour)
                    ->where('date_time', '<=', $oneMinute)
                    ->get();

        foreach ($events as $event) {
            foreach($event->attendees as $attendee) {
                $notif = Notification::create([
                    'content' => "The event '{$event->name}' is starting in an hour!",
                    'date_time' => $now,
                    'type' => 'Event',
                    'receiver_id' => $attendee->id,
                ]);
                
                dump("oi");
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
    /*
    event(new EventNotif([
        'message' => $notif->content
        //'receiver_id' => $event->receiver_id
    ]));
    */

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    function show(Request $request) {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Notification $notification)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Notification $notification)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Notification $notification)
    {
        //
    }
}
