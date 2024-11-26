<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Invite;
use App\Models\User;
use App\Models\Event;
use App\Models\Attendee;

class InviteController extends Controller
{
    public function getPending()
    {
        $invites = Invite::join('event', 'invite.event_id', '=', 'event.id')
        ->select('invite.id as invite_id', 'event.name as event_name', 'invite.invited_id as invited_id', 'invite.status as status')
        ->where('invited_id', Auth::user()->id)
        ->where('status', 'Pending')
        ->get();

        return response()->json($invites);
    }

    public function create(Request $request)
    {
        $validated = $request->validate([
            'username' => 'required|string|exists:users,username',
            'event_id' => 'required|integer|exists:event,id'
        ]);

        $inviter = $request->user();
        $invitee = User::where('username', $validated['username'])->first();
        $event = Event::findOrFail($validated['event_id']);

        if (!$invitee) {
            return response()->json(['status' => 'error', 'message' => 'No user matches the given username.']);
        }

        if ($invitee->id === $inviter->id) {
            return response()->json(['status' => 'error', 'message' => 'You cannot invite yourself.']);
        }

        // Ensure inviter is the host
        if ($event->host_id !== $request->user()->id) {
            return response()->json(['status' =>'error', 'message' => 'Unauthorized'], 403);
        }

        // Check if an invite already exists
        $existingInvite = Invite::where('inviter_id', $inviter->id)
            ->where('invited_id', $invitee->id)
            ->where('event_id', $event->id)
            ->exists();

        if ($existingInvite) {
            return response()->json(['status' => 'error', 'message' => 'This user has already been invited.']);
        }

        $invite = Invite::create([
            'inviter_id' => $inviter->id,
            'invited_id' => $invitee->id,
            'event_id' => $validated['event_id'],
            'status' => 'Pending',
        ]);

        return response()->json(['status' => 'success', 'message' => 'Invitation sent successfully!']);
    }

    public function respond(Request $request)
    {
        $validated = $request->validate([
            'invite_id' => 'required',
            'status' => 'required|in:Accepted,Declined',
        ]);

        $invite = Invite::findOrFail($validated['invite_id']);

        if ($invite->invited_id !== $request->user()->id) {
            return response()->json(['status' => 'error', 'message' => 'Unauthorized'], 403);
        }

        $invite->update(['status' => $validated['status']]);

        if ($validated['status'] === 'Accepted') {
            Attendee::create([
                'attendee_id' => $request->user()->id,
                'event_id' => $invite->event_id,
            ]);
        }

        return response()->json(['status' => 'success', 'message' => 'Response recorded successfully!']);
    }
}
