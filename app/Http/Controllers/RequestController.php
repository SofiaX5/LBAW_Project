<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request as HttpRequest;

use App\Models\Request;
use App\Models\User;
use App\Models\Event;

class RequestController extends Controller
{
    public function getPending($event_id)
    {
        $event = Event::findOrFail($event_id);

        $user = request()->user();

        if ($event->host_id !== $user->id) {
            return response()->json(['status' => 'error', 'message' => 'Unauthorized'], 403);
        }

        $requests = Request::join('event', 'request.event_id', '=', 'event.id')
        ->join('users', 'request.requester_id', '=', 'users.id')
        ->where('event.id', $event_id)
        ->where('status', 'Pending')
        ->select('request.id as request_id', 'request.status as status', 'users.name as name', 'users.username as username', 'users.email as email', 'users.id as id')
        ->get();

        // Creating an array with the image url for each user. if the user has no image, the url will be null
        foreach ($requests as $request) {
            $request->image = User::find($request->id)->image;
        }

        return response()->json($requests);
    }

    public function create(HttpRequest $request)
    {
        $validated = $request->validate([
            'event_id' => 'required|integer|exists:event,id'
        ]);

        $requester = $request->user();
        $event = Event::findOrFail($validated['event_id']);

        // You can't send a request to a public event
        if (!$event->private) return response()->json(['status' => 'error', 'message' => 'Unauthorized']);

        // Check if the user is already attending the event / is the host
        $isAttending = $event->attendees()->where('attendee_id', $requester->id)->exists();
        if ($isAttending || $event->host_id === $requester->id) {
            return response()->json(['status' => 'error', 'message' => 'You are already attending this event.']);
        }

        // Check if a request already exists
        $existingRequest = Request::where('requester_id', $requester->id)
            ->where('event_id', $event->id)
            ->where('status', 'Pending')
            ->exists();

        if ($existingRequest) {
            return response()->json(['status' => 'error', 'message' => 'You have already requested to join this event.']);
        }

        $nrequest = Request::create([
            'requester_id' => $requester->id,
            'event_id' => $validated['event_id'],
            'status' => 'Pending',
        ]);

        return response()->json(['status' => 'success', 'message' => 'Invitation sent successfully!']);
    }

    public function respond(HttpRequest $request)
    {
        $validated = $request->validate([
            'request_id' => 'required',
            'status' => 'required|in:Accepted,Declined',
        ]);

        $nrequest = Request::findOrFail($validated['request_id']);
        $event = Event::findOrFail($nrequest->event_id);

        if ($event->host->id !== $request->user()->id) {
            return response()->json(['status' => 'error', 'message' => 'Unauthorized'], 403);
        }

        $nrequest->update(['status' => $validated['status']]);

        // In case there are tickets we cannot add already the user into the event
        if ($validated['status'] === 'Accepted' && !$event->capacity) { 
            $event->addAttendee($nrequest->requester_id);
        }

        return response()->json(['status' => 'success', 'message' => 'Request accepted successfully!']);
    }
}
