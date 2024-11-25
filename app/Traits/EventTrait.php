<?php

namespace App\Traits;

use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

trait EventTrait
{
    public function ShowEvent(int $id){
        $event = Event::find($id);
        if ($event) {
            return view('pages.single_event', ['event' => $event]);
        }
        else {
            // Error handling
        }
        return $event->name;
    }
        
    public function EditEvent(int $id){
        $event = Event::find($id);
        return view('pages.edit_event', ['event' => $event]);
    }

    public function UpdateEvent(Request $request, int $id){
         /** 
         * Missing validation
        */

        $event = Event::find($id);

        // Updating the data
        $event->name = $request->input('name');
        $datetime = join(' ', explode('T', $request->input('date_time'))) . ":00";
        $event->date_time = $datetime;
        $event->location = $request->input('location');
        $event->capacity = $request->input('capacity');
        $event->description = $request->input('description');
        $event->save();
    }
}