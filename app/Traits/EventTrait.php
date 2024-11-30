<?php

namespace App\Traits;

use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

trait EventTrait
{
    public function ShowEvent(int $id){
        $event = Event::find($id);

        if ($event) {
            return view('pages.single_event', ['event' => $event, 'error' => false]);
        }
        else {
            return view('pages.single_event', ['event' => $event, 'error' => true]);
        }
        
        return $event->name;
    }
        
    public function EditEvent(int $id){
        $this->authorize('edit', Auth::user(), Event::class);
        $event = Event::find($id);

        return view('pages.edit_event', ['event' => $event]);
    }

    public function UpdateEvent(Request $request, int $id){
        $this->authorize('update', Auth::user(), Event::class);

        $request->validate([
            'name' => 'required|string|max:250',
            'description' => 'required|string|max:500',
            'date_time' => [
                'required',
                'date',
                function ($attribute, $value, $fail) {
                    $eventDateTime = new \DateTime($value);
                    $now = new \DateTime();
                    $nowPlus24Hours = $now->add(new \DateInterval('PT24H'));
    
                    if ($eventDateTime <= $nowPlus24Hours) {
                        $fail('The event must be scheduled at least 24 hours from now.');
                    }
                },
            ],
            'location' => 'required|string|max:250',
            'capacity' => 'nullable|integer|min:1',
        ]);

        $event = Event::find($id);

        // Updating the data
        $event->name = $request->input('name');
        $datetime = join(' ', explode('T', $request->input('date_time'))) . ":00";
        $event->date_time = $datetime;
        $event->location = $request->input('location');
        $event->capacity = $request->input('capacity');
        $event->description = $request->input('description');

        $event->save();

        return redirect()->route('events.show', ['id' => $event->id])->with('success', 'Event updated successfully!');
    }
}