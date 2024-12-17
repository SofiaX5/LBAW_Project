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
        $request->validate([
            'event_id' => 'required|exists:event,id',
            'price' => 'required|numeric|min:0',
        ]);

        $ticket = Ticket::create([
            'buyer_id' => Auth::id(),
            'event_id' => $request->event_id,
            'price' => $request->price,
            'status' => 'Active',
            'purchase_date' => now(),
        ]);

        return redirect()->back()->with('success', 'Ticket purchased with success.');
    }

    public function refund($id)
    {
        $ticket = Ticket::find($id);
        if (!$ticket) return redirect()->back()->with('error', 'Ticket not found.');

        if ($ticket->status == 'Refunded') return redirect()->back()->with('error', 'Ticket already refunded.');
        $ticket->update(['status' => 'Refunded']);
        return redirect()->back()->with('success', 'Ticket refunded with success.');
    }

}
