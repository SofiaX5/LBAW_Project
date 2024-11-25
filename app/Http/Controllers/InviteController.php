<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Invite;
use App\Models\User;
use App\Models\Event;

class InviteController extends Controller
{
    public function create(Request $request)
    {
        $validated = $request->validate([
            'username' => 'required|string|exists:users,username',
            'event_id' => 'required|exists:events,id'
        ]);

        $invitedUser = User::where('username', $validated['username'])->first();
        $event = Event::findOrFail($validated['event_id']);

        // Ensure inviter is the host
        if ($event->host_id !== $request->user()->id) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $invite = Invite::create([
            'inviter_id' => $request->user()->id,
            'invited_id' => $invitedUser->id,
            'event_id' => $validated['event_id'],
            'status' => 'Pending',
        ]);

        return response()->json(['message' => 'Invite sent successfully!']);
    }

    public function respond(Request $request, $id)
    {
        $validated = $request->validate([
            'status' => 'required|in:Accepted,Declined',
        ]);

        $invite = Invite::findOrFail($id);

        if ($invite->invited_id !== $request->user()->id) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $invite->update(['status' => $validated['status']]);

        if ($validated['status'] === 'Accepted') {
            \App\Models\Attendee::create([
                'attendee_id' => $request->user()->id,
                'event_id' => $invite->event_id,
            ]);
        }

        return response()->json(['message' => 'Response recorded successfully!']);
    }
}
