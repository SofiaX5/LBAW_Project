<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class TicketController extends Controller
{
    public function store(Request $request)
    {
        $user_id = Auth::user()->id;
        // Validation
        $request->validate([
            'event_id' => 'required|exists:event,id',
        ]);

        $event_id = $request->input('event_id');
        $existingTicket = Ticket::where('buyer_id', $user_id)
                            ->where('event_id', $request->event_id)
                            ->where('status', 'Active')
                            ->first();

        if ($existingTicket) return redirect()->back()->with('error', 'You already have an active ticket for this event.');

        $ticket = Ticket::create([
            'buyer_id' => $user_id,
            'event_id' => $request->event_id,
            'status' => 'Active',
            'purchase_date' => now(),
        ]);

        $event = Event::find($event_id);
        if ($event) $event->addAttendee($ticket->buyer_id);
        else return redirect()->back()->with('error', 'Event not found.');

        // Add event to user google calendar
        $calendar = new \App\Providers\GoogleCalendarServiceProvider(Auth::user()->id);
        $google = $calendar->addEvent($event);
        return redirect()->back()->with('success', 'Ticket purchased with success.');
    }

    public function refund(Request $request)
    {
        $user_id = Auth::user()->id;
        // Validation
        $request->validate([
            'event_id' => 'required|exists:event,id',
        ]);

        $ticket = Ticket::where('buyer_id', $user_id)
                    ->where('event_id', $request->event_id)
                    ->where('status', 'Active')
                    ->first();

        if (!$ticket) return redirect()->back()->with('error', 'Ticket not found.');
        if ($ticket->status == 'Refunded') return redirect()->back()->with('error', 'Ticket already refunded.');
        
        $ticket->update(['status' => 'Refunded']);

        $event = Event::find($request->event_id);
        if ($event) $event->removeAttendee($ticket->buyer_id);
        else return redirect()->back()->with('error', 'Event not found.');

        // Remove event to user google calendar
        $calendar = new \App\Providers\GoogleCalendarServiceProvider($user_id);
        $google = $calendar->removeEvent($event);
        return redirect()->back()->with('success', 'Ticket refunded with success.');
    }

}
