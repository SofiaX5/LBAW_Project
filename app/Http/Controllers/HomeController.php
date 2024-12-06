<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Event;

class HomeController extends Controller
{


    public function index()
    {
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

    public function blocked(){
        return view('pages.blocked');
    }
    
}
