<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\User;
use App\Models\Report;
use App\Models\Tag;
use App\Models\Ticket;
use App\Traits\EventTrait;
use App\Traits\ImageTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class EventController extends Controller
{
    use EventTrait;
    
    public function index()
    {
        if (\Auth::guard('admin')->check()) {
            $user_check = \Auth::guard('admin')->getUser();
        } else {
            $user_check = Auth::user();
        }       
        if ($user_check) {
            if ($user_check->cannot('index',  Event::class)) {
                return redirect()->route('unauthorized');
            }
        } 

        $upcomingEvents = Event::withCount('attendees')
                                ->where('date_time', '>=', now())
                                ->where('private', false)
                                ->orderBy('date_time', 'asc')
                                ->get();

        $trendingEvents = Event::withCount('attendees')
                                ->where('private', false)
                                ->orderBy('attendees_count', 'desc')
                                ->get();

        return view('pages.home', [
            'upcomingEvents' => $upcomingEvents,
            'trendingEvents' => $trendingEvents,
        ]);
    }


    public function create(){
        if (\Auth::guard('admin')->check()) {
            $user_check = \Auth::guard('admin')->getUser();
        } else {
            $user_check = Auth::user();
        } 

        if ($user_check) {
            if ($user_check->cannot('create',  Event::class)) {
                return redirect()->route('unauthorized');
            }
        } else {
            return redirect()->route('unauthorized');
        }

        $tags = Tag::all();
        return view('pages.create_event', compact('tags'));
    }

    public function store(Request $request){
        if (\Auth::guard('admin')->check()) {
            $user_check = \Auth::guard('admin')->getUser();
        } else {
            $user_check = Auth::user();
        } 

        if ($user_check) {
            if ($user_check->cannot('create',  Event::class)) {
                return redirect()->route('unauthorized');
            }
        } else {
            return redirect()->route('unauthorized');
        }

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
            'event_image' => 'nullable',
            'price' => 'nullable|numeric|min:0',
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
            'ticket_price' => $request->price?: 0,
        ]);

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
            if ($check) $urls = ImageTrait::addEventImage($request, $event->id);
            else return redirect()->back()->with('error', 'Bad file extention. Allowed file extentions are: jpeg, png, jpg, gif.');
        }

        // if ($request->hasFile('event_image')) { 
        //     $url = ImageTrait::createImage($request, 'event_image');
        //     $event->images()->create(['url' => $url]);
        // }

        // Get tags of the event
        $event->tags()->sync($request->input('tags', []));
        return redirect()->route('events.show', ['id' => $event->id]);
    }

    public function show(int $id)
    {
        return $this->ShowEvent($id); // Use of event trait
    }

    public function edit(int $id){
        $event = Event::find($id);
        if (!$event) return redirect()->route('events.show', ['id' => $event->id])->with('error', 'Event not found.');

        return $this->EditEvent($id);
    }

    public function update(Request $request, int $id){
        $event = Event::find($id);
        if (!$event) return redirect()->route('events.show', ['id' => $event->id])->with('error', 'Event not found.');

        if (\Auth::guard('admin')->check()) {
            $user_check = \Auth::guard('admin')->getUser();
        } else {
            $user_check = Auth::user();
        } 

        if ($user_check) {
            if ($user_check->cannot('update', $event)) {
                return redirect()->route('unauthorized');
            }
        } else {
            return redirect()->route('unauthorized');
        }

        return $this->UpdateEvent($request, $id);
    }

    public function destroy(int $id)
    {
        $event = Event::find($id);
        if (!$event) return redirect()->route('users.events', ['id' => Auth::user()->id])->with('error', 'Event not found.');
        
        if (\Auth::guard('admin')->check()) {
            $user_check = \Auth::guard('admin')->getUser();
        } else {
            $user_check = Auth::user();
        } 

        if ($user_check) {
            if ($user_check->cannot('delete', $event)) {
                return redirect()->route('unauthorized');
            }
        } else {
            return redirect()->route('unauthorized');
        }

        $now = new \DateTime();
        $nowPlus24Hours = $now->add(new \DateInterval('PT24H'));
    
        if ($event->date_time > $nowPlus24Hours) { // Delete if event is not in the next 24 hours
            if (\Auth::guard('admin')->check()) {
                $user_check = \Auth::guard('admin')->getUser();
            } else {
                $user_check = Auth::user();
            } 
    
            if ($user_check) {
                if ($user_check->cannot('delete',  $event)) {
                    return redirect()->route('unauthorized');
                }
            } else {
                return redirect()->route('unauthorized');
            }

            try {
                foreach ($event->attendees as $attendee) {
                    $calendar = new \App\Providers\GoogleCalendarServiceProvider($attendee->id);
                    $calendar->removeEvent($event);
                }
                $event->delete();
                return redirect()->route('users.events', ['id' => Auth::user()->id])
                                ->with('success', 'Event deleted with sucess.');
            } catch (\Exception $e) {
                return redirect()->route('users.events', ['id' => Auth::user()->id])
                                ->with('error', 'An error occurred while deleting the event.');
            }
        } else {
            return redirect()->route('events.edit', ['id' => $event->id])
                            ->with('error', 'You cannot cancel an event within 24 hours of its start time.');
        }
    }

    // For host
    public function showAttendees($id) {
        $event = Event::find($id);
        if (!$event) return redirect()->route('users.events', ['id' => Auth::user()->id])->with('error', 'Event not found.');
        
        $attendees = $event->attendees()->paginate(15, ['*'], 'att');
        $requests = $event->requests()->paginate(10, ['*'], 'req');

        foreach ($requests as $request) {
            $request->image = User::find($request->id)->image;
        }

        return view('pages.manage_attendees', [
            'event' => $event,
            'attendees' => $attendees,
            'requests' => $requests,
        ]);
    }

    // For other attendees
    public function showAttendeesList($id) {
        $event = Event::find($id);
        if (!$event) return redirect()->route('users.events', ['id' => Auth::user()->id])->with('error', 'Event not found.');

        $attendees = $event->attendees()->paginate(20);
        $number = count($event->attendees);
        return view('pages.list_attendees', [
            'event' => $event,
            'attendees' => $attendees,
            'number' => $number,
        ]);
    }

    public function removeAttendee($id, $attendee_id) {
        $event = Event::find($id);
        if (!$event) return redirect()->route('users.events', ['id' => Auth::user()->id])->with('error', 'Event not found.');

        if (\Auth::guard('admin')->check()) {
            $user_check = \Auth::guard('admin')->getUser();
        } else {
            $user_check = Auth::user();
        } 

        if ($user_check) {
            if ($user_check->cannot('changeAttendance',  $event)) {
                return redirect()->route('unauthorized');
            }
        } else {
            return redirect()->route('unauthorized');
        }

        if (!empty($event->capacity)) {
            $ticket = Ticket::where('buyer_id', $attendee_id)
                    ->where('event_id', $id)
                    ->where('status', 'Active')
                    ->first();

            if (!$ticket) return redirect()->back()->with('error', 'Ticket not found.');
            if ($ticket->status == 'Refunded') return redirect()->back()->with('error', 'Ticket already refunded.');
            $ticket->update(['status' => 'Refunded']);
        }

        $calendar = new \App\Providers\GoogleCalendarServiceProvider($attendee_id);
        $google = $calendar->removeEvent($event);
        
        $event->removeAttendee($attendee_id);

        return redirect()->route('events.manage_attendees', ['id' => $event->id]);
    }


    public function search(Request $request){

        $request->validate([
            'query' => 'nullable|string|max:255',
        ]);

        $query = $request->input('query');
        $tagsChecked = $request->input('tags', []);
        $private = $request->input('private', null);  
        $timing = $request->input('timing', null);
        $capacity = $request->input('capacity', null);
        $day = $request->input('day');
        $month = $request->input('month');
        $year = $request->input('year');
        $sort = $request->input('sort');
        $sort_order = $request->input('sort_order');
        $tags = Tag::all();

        // Select all public events
        $eventsQuery = Event::select('id', 'name', 'description', 'location', 'date_time', 'private')
            ->withCount('attendees');
        
        if ($query) { // If we have a query, FTS
            $modifiedQuery = implode(' | ', array_map(function ($term) {
                return $term . ':*';
            }, explode(' ', $query)));

            $eventsQuery->whereRaw("tsvectors @@ to_tsquery('simple', ?)", [$modifiedQuery]);
        }

        // Filters
        if (!empty($tagsChecked)) {
            $eventsQuery->whereHas('tags', function ($query) use ($tagsChecked) {
                $query->whereIn('tag.id', $tagsChecked);
            });
        }

        // Private events
        if ($private == 'public') {
            $eventsQuery->where('private', false);
        } elseif ($private == 'private') {
            $eventsQuery->where('private', true);
        }

        if ($timing === 'coming') {
            $eventsQuery->where('date_time', '>=', now());
        } elseif ($timing === 'past') {
            $eventsQuery->where('date_time', '<', now());
        }
        
        if ($capacity === 'unlimited') {
            $eventsQuery->whereNull('capacity');
        } elseif ($capacity === 'limited') {
            $eventsQuery->whereNotNull('capacity');
        }

        if ($day) {
            $eventsQuery->whereDay('date_time', $day);
        }

        if ($month) {
            $eventsQuery->whereMonth('date_time', $month);
        }
    
        if ($year) {
            $eventsQuery->whereYear('date_time', $year);
        }

        if ($sort === 'date') {
            $eventsQuery->orderBy('date_time', in_array($sort_order, ['asc', 'desc']) ? $sort_order : 'asc');
        } elseif ($sort === 'attendees') {
            $eventsQuery->orderBy('attendees_count', in_array($sort_order, ['asc', 'desc']) ? $sort_order : 'desc');
        } elseif ($sort === 'name') {
            $eventsQuery->orderBy('name', in_array($sort_order, ['asc', 'desc']) ? $sort_order : 'desc');
        } elseif ($sort === 'location') {
            $eventsQuery->orderBy('location', in_array($sort_order, ['asc', 'desc']) ? $sort_order : 'desc');
        }

        $events = $eventsQuery->paginate(6)->appends([
            'query' => $query,
            'tags' => $tagsChecked,
            'timing' => $timing,
            'capacity' => $capacity,
            'month' => $month,
            'year' => $year,
            'day' => $day,
            'private' => $private,
            'sort' => $sort,
            'sort_order' => $sort_order,
        ]);
        
        $events = $eventsQuery->paginate(6)->appends($request->all());
        if ($request->ajax()) {
            return view('partials.eventResults', ['events' => $events])->render();
        }
    // Resposta normal
    return view('pages.search_results', compact(
        'events', 
        'query', 
        'private', 
        'tags', 
        'tagsChecked', 
        'timing', 
        'capacity',
        'month',
        'year',
        'day',
        'sort',
        'sort_order',
    ));       
    }

    public function report(Request $request, $id){
        /*if (\Auth::guard('admin')->check()) {
            $user_check = \Auth::guard('admin')->getUser();
        } else {
            $user_check = Auth::user();
        } 

        if ($user_check) {
            if ($user_check->cannot('report',  $event)) {
                return redirect()->route('unauthorized');
            }
        } else {
            return redirect()->route('unauthorized');
        }*/

        $validatedData = $request->validate([
            'message' => 'required|string|max:1000',
        ]);

        Report::create([
            'reporter_id' => auth()->id(),
            'event_id' => $id,
            'message' => $validatedData['message'],
            'type' => 'Event',
            'status' => 'Pending',
        ]);

        return redirect()->back()->with('success', 'Report submitted successfully!');
    }

    public function changeAttendance($id, $user_id)
    {
        $event = Event::find($id);
        if (!$event) return response()->json([
            "error" => "This event does not exist.",
        ]);

        if (\Auth::guard('admin')->check()) {
            $user_check = \Auth::guard('admin')->getUser();
        } else {
            $user_check = Auth::user();
        } 

        if ($user_check) {
            if ($user_check->cannot('changeAttendance',  $event)) {
                return redirect()->route('unauthorized');
            }
        } else {
            return redirect()->route('unauthorized');
        }
        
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

        $google = "";

        if ($joined) {
            $calendar = new \App\Providers\GoogleCalendarServiceProvider($user_id);
            $google = $calendar->addEvent($event);
        } else {
            $calendar = new \App\Providers\GoogleCalendarServiceProvider($user_id);
            $google = $calendar->removeEvent($event);
        }
        
        return response()->json([
            "joined" => $joined,
            "google" => "$google",
        ]);
    }

    public function showBuyTicket($id, $user_id)
    {
        $event = Event::find($id);
        if (!$event) {
            return redirect()->back()->with('error', 'Event not found.');
        }
        $ticket = Ticket::checkIfTicketExists($user_id, $id);
        return view('pages.buy_ticket', compact('event', 'user_id', 'ticket'));
    }
}
