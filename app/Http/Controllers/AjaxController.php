<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Event;

class AjaxController extends Controller
{
    public function changeAttendance(Request $request, $id, $user_id)
    {
        /** 
         * Missing validation
        */

        $event = Event::find($id);

        $attendee = $event->attendees()->where('attendee_id', '=', (int)$user_id)->first() == NULL;

        $joined = false;

        if (!$attendee) {
            $event->removeAttendee($user_id);
        }
        else {
            if ($event->private) {
                return response()->json([
                    "error" => "This event is private. You must be invited to join.",
                ]);
            }
            $event->addAttendee($user_id);
            $joined = true;   
        }

        $event->save();
        
        return response()->json([
            "joined" => $joined,
        ]);
    }
    
}
