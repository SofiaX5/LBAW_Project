<?php

namespace App\Http\Controllers\Admin;

use App\Traits\EventTrait;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Event;

class AdminEventController extends Controller
{
    use EventTrait;
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
{
    $query = $request->input('query'); // Obter a query do request

    if (!empty($query)) {
        // Modificar a query para o formato usado pelo full text search
        $modifiedQuery = implode(' | ', array_map(function ($term) {
            return $term . ':*';
        }, explode(' ', $query)));

        // Buscar eventos usando full text search
        $events = Event::select('id', 'name', 'description', 'location', 'date_time', 'host_id')
            ->with(['host']) 
            ->withCount('attendees')
            ->whereRaw("tsvectors @@ to_tsquery('simple', ?)", [$modifiedQuery])
            ->orderByRaw("ts_rank(tsvectors, to_tsquery('simple', ?)) DESC", [$modifiedQuery])
            ->paginate(10)
            ->appends(['query' => $query]);
    } else {
        // Sem query, apenas exibir todos os eventos públicos
        $events = Event::select('id', 'name', 'description', 'location', 'date_time', 'host_id')
            ->with(['host']) 
            ->withCount('attendees')
            ->paginate(10);
    }

    // Retornar a view com os eventos e a query atual (se houver)
    return view('pages.adminEvents', compact('events', 'query'));
}


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return $this->ShowEvent($id);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        return $this->EditEvent($id);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $this->UpdateEvent($request, $id);
        return redirect()->route('admin.events.show', ['id' => $id])->with('success', 'Event updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $event = Event::find($id);
        try {
            $event->delete();
            return redirect()->route('admin.events.index')
                             ->with('success', 'Event deleted with sucess.');
        } catch (\Exception $e) {
            dd($e);
            return redirect()->route('admin.events.index')
                             ->with('error', 'An error occurred while deleting the event.');
        }
    }
}
