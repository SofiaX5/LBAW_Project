<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Event;
use Symfony\Component\HttpFoundation\Response;

class CheckEventHost
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $event_id = $request->route('id'); // Get the 'id' parameter from the route
        $event = Event::find($event_id); // Fetch the event

        if (!$event || (Auth::check() && Auth::id() !== $event->host_id) || !Auth::check()) {
            return redirect('/home'); // Redirect if the user is not the host or event not found
        }

        return $next($request);
    }
}
