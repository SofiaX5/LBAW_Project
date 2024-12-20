<?php

namespace App\Http\Controllers\Admin;

use App\Traits\EventTrait;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Event;

class AdminEventController extends Controller
{
    use EventTrait;

    public function index(Request $request)
    {
        // Validation
        $validatedData = $request->validate([
            'query' => 'nullable|string|max:255',
        ]);
        $query = $validatedData['query'] ?? null; 
        
        // \Auth::guard('admin')->getUser()->can('index');
        if (!empty($query)) { // FTS 
            $modifiedQuery = implode(' | ', array_map(function ($term) {
                return $term . ':*';
            }, explode(' ', $query)));

            $events = Event::select('id', 'name', 'description', 'location', 'date_time', 'host_id')
                ->with(['host']) 
                ->withCount('attendees')
                ->whereRaw("tsvectors @@ to_tsquery('simple', ?)", [$modifiedQuery])
                ->orderByRaw("ts_rank(tsvectors, to_tsquery('simple', ?)) DESC", [$modifiedQuery])
                ->paginate(10)
                ->appends(['query' => $query]);

        } else { // In case we have an empty search query, we just take all events
            $events = Event::select('id', 'name', 'description', 'location', 'date_time', 'host_id')
                ->with(['host']) 
                ->withCount('attendees')
                ->paginate(10);
        }

        return view('pages.adminEvents', compact('events', 'query'));
    }

    public function show(string $id)
    {
        if (\Auth::guard('admin')->getUser()->can('view', Event::find($id)))
            return $this->ShowEvent($id); // Use of the event trait
    }

    public function edit(string $id)
    {   
        if (\Auth::guard('admin')->getUser()->can('edit', Event::find($id)))
            return $this->EditEvent($id); // Use of the event trait
    }

    public function update(Request $request, string $id)
    {
        if (\Auth::guard('admin')->getUser()->can('update', Event::find($id)))
            return $this->UpdateEvent($request, $id); // Use of the event trait
    }

    public function destroy(string $id)
    {
        $event = Event::find($id);
        if (!$event) return redirect()->route('admin.events.index')->with('error', 'Event not found.');

        if (\Auth::guard('admin')->getUser()->can('delete', $event)) {
            // Delete event
            try {
                // Delete event from google calendar
                foreach ($event->attendees as $attendee) {
                    $calendar = new \App\Providers\GoogleCalendarServiceProvider($attendee->id);
                    $calendar->removeEvent($event);
                }
                $event->delete();
                return redirect()->route('admin.events.index')
                                ->with('success', 'Event deleted with sucess.');
            } 
            catch (\Exception $e) {
                return redirect()->route('admin.events.index')
                                ->with('error', 'An error occurred while deleting the event.');
            }
        }
    }
}
