<?php

namespace App\Http\Controllers;

use App\Traits\EventTrait;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Event;

class HomeController extends Controller
{
    use EventTrait;

    public function index()
    {
        $upcomingEvents = Event::where('date_time', '>=', now())  // Filtra eventos futuros
                            ->orderBy('date_time', 'asc')  // Ordena pela data
                            ->get();
    
        // Recupera os eventos mais populares, ou seja, com mais attendees
        // Considerando que o relacionamento "attendees" está configurado
        $trendingEvents = Event::withCount('attendees')  // Conta o número de participantes
                            ->orderBy('attendees_count', 'desc')  // Ordena pela quantidade de participantes
                            ->get();
        
        // Passa os eventos para a view
        return view('pages.home', [
            'upcomingEvents' => $upcomingEvents,
            'trendingEvents' => $trendingEvents
    ]);
    }
    
}
