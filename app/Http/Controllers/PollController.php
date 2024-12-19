<?php

namespace App\Http\Controllers;

use App\Models\Poll;
use App\Models\Event;
use App\Models\Option;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;

class PollController extends Controller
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
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'event_id' => 'required|exists:event,id',
            'question' => 'required|string|max:255',
            'options' => 'required|array|min:2|max:6',
            'options.*' => 'required|string|max:255'
        ]);

        if (\Auth::guard('admin')->check()) {
            $user_check = \Auth::guard('admin')->getUser();
        } else {
            $user_check = Auth::user();
        } 

        if ($user_check->cannot('createPoll',  Event::findOrFail($validated['event_id']))) {
            return redirect()->route('unauthorized');
        }

        $poll = Poll::create($validated);
        // This should probably be done in OptionController, but it works so whatever
        $options = array_map(function ($option) use ($poll) {
            return ['name' => $option, 'poll_id' => $poll->id];
        }, $validated['options']);
        Option::insert($options);

        return redirect()->back()->with('success', 'Poll created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Poll $poll)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Poll $poll)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Poll $poll)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id)
    {
        $poll = Poll::findOrFail($id);

        if (\Auth::guard('admin')->check()) {
            $user_check = \Auth::guard('admin')->getUser();
        } else {
            $user_check = Auth::user();
        } 

        if ($user_check->cannot('delete',  $comment)) {
            return redirect()->route('unauthorized');
        }

        $poll->delete();

        return redirect()->back()->with('success', 'Poll deleted successfully!');
    }
}
