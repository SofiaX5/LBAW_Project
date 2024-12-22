<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Invite;
use App\Models\User;
use App\Models\Event;
use App\Models\Notification;

class InviteController extends Controller
{
    public function getPending()
    {
        if (\Auth::guard('admin')->check()) $user_check = \Auth::guard('admin')->getUser();
        else $user_check = Auth::user();

        if ($user_check->cannot('getPending',  Invite::class)) {
            return redirect()->route('unauthorized');
        }

        $invites = Invite::join('event', 'invite.event_id', '=', 'event.id')
        ->select('invite.id as invite_id', 'event.id as event_id', 'event.name as event_name', 'invite.invited_id as invited_id', 'invite.status as status')
        ->where('invited_id', Auth::user()->id)
        ->where('status', 'Pending')
        ->get();

        return response()->json($invites);
    }

    public function create(Request $request)
    {
        // Validation
        $validated = $request->validate([
            'username' => 'required|string',
            'event_id' => 'required|integer|exists:event,id'
        ]);

        $inviter = $request->user();
        $invitee = User::where('username', $validated['username'])->first();
        $event = Event::findOrFail($validated['event_id']);

        if (\Auth::guard('admin')->check()) $user_check = \Auth::guard('admin')->getUser();
        else $user_check = Auth::user();

        // Should be using policies, but it seems they aren't working with ajax requests
        // Checks if user is admin or if the event is private but the inviter is not the host or if user isn't an attendee
        if ($user_check->isAdmin() || ($event->private && $event->host_id !== $inviter->id)) {
            return response()->json(['status' => 'error', 'message' => "Unauthorized."]);
        }

        // Check if event has passed
        if ($event->hasPassed()) {
            return response()->json(['status' => 'error', 'message' => 'Event has already passed.']);
        }

        // Check if event is filled to capacity
        if ($event->capacity) { // && $event->attendees()->count() >= $event->capacity) {
            return response()->json(['status' => 'error', 'message' => 'You cannot invite users to events with limited capacity.']);
        }

        // Check invitee
        if (!$invitee) return response()->json(['status' => 'error', 'message' => 'No user matches the given username.']);
        if ($invitee->id === $inviter->id) {
            return response()->json(['status' => 'error', 'message' => 'You cannot invite yourself.']);
        }

        // Check if user is already in event
        $isInviteeInEvent = $event->attendees()->where('attendee_id', $invitee->id)->exists();
        if ($isInviteeInEvent) {
            return response()->json(['status' => 'error', 'message' => 'This user is already part of the event.']);
        }

        // Check if an invite pending already exists
        $existingInvite = Invite::
            where('invited_id', $invitee->id)
            ->where('event_id', $event->id)
            ->where('status', 'Pending')
            ->exists();

        if ($existingInvite) return response()->json(['status' => 'error', 'message' => 'This user has already been invited to this event.']);

        $invite = Invite::create([
            'inviter_id' => $inviter->id,
            'invited_id' => $invitee->id,
            'event_id' => $validated['event_id'],
            'status' => 'Pending',
        ]);

        $now = now();
        Notification::create([
            'content' => "You have been invited to '{$event->name}'",
            'date_time' => $now,
            'type' => 'Invite',
            'invite_id' => $invite->id,
            'receiver_id' => $invitee->id,
        ]);

        return response()->json(['status' => 'success', 'message' => 'Invitation sent successfully!']);
    }

    public function respond(Request $request)
    {
        // Validation
        $validated = $request->validate([
            'invite_id' => 'required',
            'status' => 'required|in:Accepted,Declined',
        ]);

        $invite = Invite::findOrFail($validated['invite_id']);
        $event = Event::findOrFail($invite->event_id);

        if (\Auth::guard('admin')->check()) $user_check = \Auth::guard('admin')->getUser();
        else $user_check = Auth::user();

        // Should be using policies, but it seems they aren't working with ajax requests
        // Checks if user is admin or if the event is private but the inviter is not the host or if user isn't an attendee
        if ($validated['status'] == 'Accepted' && ($user_check->isAdmin() || ($event->private && $event->host_id !== $invite->inviter->id))) {
            return response()->json(['status' => 'error', 'message' => "Unauthorized to accept invite."]);
        }

        // Check if event is filled to capacity
        if ($validated['status'] == 'Accepted' && $event->capacity) { // && $event->attendees()->count() >= $event->capacity) {
            return response()->json(['status' => 'error', 'message' => 'Error: You cannot be invited to events with limited capacity.']);
        }

        if ($invite->invited_id !== $request->user()->id) {
            return response()->json(['status' => 'error', 'message' => 'Unauthorized'], 403);
        }

        $invite->update(['status' => $validated['status']]);

        // If accepted add attendee to event
        if ($validated['status'] === 'Accepted') {
            if ($event->hasPassed()) return response()->json(['status' => 'success', 'message' => 'Event has already passed']);
            $event->addAttendee($invite->invited_id);
        }

        return response()->json(['status' => 'success', 'message' => 'Response recorded successfully!']);
    }
}
