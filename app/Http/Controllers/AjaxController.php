<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Event;

class AjaxController extends Controller
{
    public function changeAttendance(Request $request, $id, $user_id)
    {
        $event = Event::find($id);
        if (!$event) return response()->json([
            "error" => "This event does not exist.",
        ]);

        $attendee = $event->attendees()->where('attendee_id', '=', (int)$user_id)->first() == NULL;
        $joined = false;

        // If it is attending then remove
        if (!$attendee) {
            $event->removeAttendee($user_id);
        } 
        else { // If it is not attending then add to event
            if ($event->private) {
                return response()->json([
                    "error" => "This event is private. You must be invited to join.",
                ]);
            }

            // Check if event capacity is full
            $currentAttendees = $event->attendees()->count();
            if ($event->capacity !== null && $currentAttendees >= $event->capacity) {
                return response()->json([
                    "error" => "This event is full. You cannot join.",
                ]);
            }

            // Join event
            $event->addAttendee($user_id);
            $joined = true;   
        }

        $event->save();
        return response()->json([
            "joined" => $joined,
        ]);
    }
    
}
