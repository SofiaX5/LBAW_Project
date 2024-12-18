<?php

namespace App\Traits;

use App\Models\Event;
use App\Models\Tag;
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
            return redirect()->back()->with('error', 'Event not found.');
        }
    }
        
    public function EditEvent(int $id){
        $event = Event::find($id);
        if (!$event) return redirect()->back()->with('error', 'Event not found.');
        
        $this->authorize('edit', $event);

        $tags = Tag::all();
        $selectedTags = $event->tags->pluck('id')->toArray();
        return view('pages.edit_event', compact('event', 'tags', 'selectedTags'));
    }

    public function UpdateEvent(Request $request, int $id){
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
            'event_image' => 'nullable',
        ]);
        
        $event = Event::find($id);
        $privacy = $request->has('private');
        
        $old_event = $event;

        $event->update([
            'name' => $request->input('name'),
            'description' => $request->input('description'),
            'date_time' => $request->input('date_time'),
            'location' => $request->input('location'),
            'capacity' => $request->input('capacity') ?: null,
            'private' => $privacy,
        ]);

        foreach ($event->attendees as $attendee) {
            $calendar = new \App\Providers\GoogleCalendarServiceProvider($attendee->id);
            $calendar->updateEvent($old_event, $event);
        }

        for ($i = 0; $i < count($event->images()->get()); $i++) {
            $checkbox = $request->input('carousel-delete-'.$i);
            if ($checkbox == null) {
                continue;
            }
            else {
                ImageTrait::destroyImage($checkbox);
            }
        }

        $allowed_extentions = ['jpeg', 'png', 'jpg', 'gif'];
        if ($request->hasFile('event_image')) { 
            $files = $request->file('event_image');
            $check = true;
            foreach ($files as $file) {
                if (!in_array($file->getClientOriginalExtension(), $allowed_extentions)) {
                    $check = false;
                    break;
                }
            }
            if ($check) $urls = ImageTrait::addEventImage($request, $id);
            else return redirect()->back()->with('error', 'Bad file extention. Allowed file extentions are: jpeg, png, jpg, gif.');
        }

        $event->tags()->sync($request->input('tags', []));

        if (Auth::user()->isAdmin()) {
            return redirect()->route('admin.events.show', ['id' => $event->id])->with('success', 'Event updated successfully!');
        }
        return redirect()->route('events.show', ['id' => $event->id])->with('success', 'Event updated successfully!');
    }

}