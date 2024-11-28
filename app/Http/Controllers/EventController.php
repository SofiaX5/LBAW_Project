<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EventController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pages.create_event');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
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
            'private' => 'required|in:0,1',
        ]);

        $userId = $request->user()->id;

        $event = Event::create([
            'name' => $request->name,
            'host_id' => $userId,
            'description' => $request->description,
            'date_time' => $request->date_time,
            'location' => $request->location,
            'capacity' => $request->capacity,
            'private' => $request->private, 
        ]);

        return redirect()->route('events.show', ['id' => $event->id]);
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id)
    {
        $event = Event::find($id);

        if ($event) {
            return view('pages.single_event', ['event' => $event]);
        }
        else {
            return view('pages.single_event', ['event' => $event, 'error' => true]);
        }
        
        return $event->name;
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(int $id)
    {
        $event = Event::find($id);

        return view('pages.edit_event', ['event' => $event]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, int $id)
    {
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

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id)
    {
        $event = Event::find($id);

        try {
            $event->delete();
            return redirect()->route('users.events', ['id' => Auth::user()->id])
                             ->with('success', 'Event deleted with sucess.');
        } catch (\Exception $e) {
            return redirect()->route('users.events', ['id' => Auth::user()->id])
                             ->with('error', 'An error occurred while deleting the event.');
        }
    }

    /**
     * Show the manage attendees page
     */
    public function showAttendees($id) {
        $event = Event::find($id);
        $attendees = $event->attendees;
        return view('pages.manage_attendees', [
            'event' => $event,
            'attendees' => $attendees,
        ]);
    }

    /**
     * Removes and attendee
     */
    public function removeAttendee($id, $attendee_id) {
        $event = Event::find($id);
        $event->removeAttendee($attendee_id);
        return redirect()->route('events.manage_attendees', ['id' => $event->id]);
    }

    /**
     * Searches events
     */
    public function search(Request $request)
    {
        $query = $request->input('query');

        if (!$query) {
            return redirect()->route('home');
        }

        $modifiedQuery = implode(' | ', array_map(function ($term) {
            return $term . ':*';
        }, explode(' ', $query)));

        $events = Event::select('id', 'name', 'description', 'location', 'date_time')
            ->withCount('attendees')
            ->where('private', false)
            ->whereRaw("tsvectors @@ to_tsquery('simple', ?)", [$modifiedQuery])
            ->orderByRaw("ts_rank(tsvectors, to_tsquery('simple', ?)) DESC", [$modifiedQuery])
            ->paginate(10)
            ->appends(['query' => $query]);

        // Also display trending events
        $trendingEvents = Event::withCount('attendees')
                                ->where('date_time', '>=', now())
                                ->where('private', false)
                                ->orderBy('attendees_count', 'desc')
                                ->get();

        return view('pages.search_results', compact('events', 'query', 'trendingEvents'));
    }
}
