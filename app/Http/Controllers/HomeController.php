<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Event;
use Illuminate\Support\Facades\Auth;


class HomeController extends Controller
{

    public function redirectBasedOnAuth()
    {
        if (Auth::guard('admin')->check()) {
            return redirect()->route('admin.profile.show', ['id' => Auth::guard('admin')->id()]);
        }

        return redirect('/home');
    }

    public function index()
    {
        if (Auth::guard('admin')->check()){
            return redirect()->back()->with('error', 'Your cannot acess home page.');
        }

        if (Auth::check() && Auth::user()->blocked){
            return redirect()->route('blocked')->with('error', 'Your account is blocked.');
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
    
}
