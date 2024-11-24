<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Event;

class AjaxController extends Controller
{
    public function changeAttendance(Request $request)
    {
        /** 
         * Missing validation
        */

        $event = Event::findOrFail($request->event_id);

        $attendee = $event->attendees()->where('attendee_id', '=', (int)$request->user_id)->first() == NULL;

        $joined = false;


        if (!$attendee) {
            $event->removeAttendee($request->user_id);
        }
        else {
            if ($event->private) {
                return response()->json([
                    "error" => "This event is private. You must be invited to join.",
                ]);
            }
            $event->addAttendee($request->user_id);
            $joined = true;   
        }

        $event->save();
        
        return response()->json([
            "joined" => $joined,
        ]);
    }
    
}
