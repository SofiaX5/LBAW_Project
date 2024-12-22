<?php

namespace App\Traits;

use App\Models\Event;
use App\Models\Tag;
use App\Models\Invite;
use App\Models\Request;
use Illuminate\Http\Request as HttpRequest;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;


trait EventTrait
{
    public function ShowEvent(int $id)
    {
        $event = Event::find($id);
        if ($event) {
            $hasRequest = false;
            if (!Auth::guard('admin')->check() && Auth::check() && Request::isAccepted(Auth::user()->id, $event->id)){
                $hasRequest = true;
            }
            $isInvited = false;
            if (!Auth::guard('admin')->check() && Auth::check() && Invite::isInvited(Auth::user()->id, $event->id)){
                $isInvited = true;
            }
            return view('pages.single_event', ['event' => $event, 'error' => false, 'hasRequest' => $hasRequest, 'isInvited' => $isInvited]);
        }
        else {
            return redirect()->back()->with('error', 'Event not found.');
        }
    }
        
    public function EditEvent(int $id)
    {
        $event = Event::find($id);
        if (!$event) return redirect()->back()->with('error', 'Event not found.');
    
        $tags = Tag::all();
        $selectedTags = $event->tags->pluck('id')->toArray();
        return view('pages.edit_event', compact('event', 'tags', 'selectedTags'));
    }

    public function UpdateEvent(HttpRequest $request, int $id)
    {
        //Validation
        $request->validate([
            'name' => 'required|string|max:250',
            'description' => 'required|string|max:500',
            'date_time' => [
                'required',
                'date',
                // To confirm that the event is at least 24 hours from now 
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
            'price' => 'nullable|numeric|min:0',
        ]);
        
        $event = Event::find($id);
        $privacy = $request->has('private');
        $old_event = $event;

        if ($event->capacity && $request->capacity == 0) return redirect()->
            back()->with('error', 'Cannot change event capacity to unlimited because you are selling tickets');

        if (!$event->capacity && $request->capacity > 0) return redirect()->
            back()->with('error', 'Cannot limit event capacity because you are not selling tickets');

        if (count($event->attendees) > $request->capacity) return redirect()->
            back()->with('error', 'Cannot reduce capacity bellow the number of attendees');

        // Update event
            $event->update([
            'name' => $request->input('name'),
            'description' => $request->input('description'),
            'date_time' => $request->input('date_time'),
            'location' => $request->input('location'),
            'capacity' => $request->input('capacity') ?: null,
            'private' => $privacy,
            'ticket_price' => $request->price?: 0,
        ]);

        // Update event in google calendar for attendees
        foreach ($event->attendees as $attendee) {
            $calendar = new \App\Providers\GoogleCalendarServiceProvider($attendee->id);
            $calendar->updateEvent($old_event, $event);
        }

        // Delete selected images
        for ($i = 0; $i < count($event->images()->get()); $i++) {
            $checkbox = $request->input('carousel-delete-'.$i);
            if ($checkbox != null) {
                ImageTrait::destroyImage($checkbox);
            }
        }

        // Add diferent types of files to event image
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

        if (Auth::guard('admin')->check()) {
            return redirect()->route('admin.events.show', ['id' => $event->id])->with('success', 'Event updated successfully!');
        }
        return redirect()->route('events.show', ['id' => $event->id])->with('success', 'Event updated successfully!');
    }

}