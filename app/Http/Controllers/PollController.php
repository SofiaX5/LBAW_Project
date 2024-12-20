<?php

namespace App\Http\Controllers;

use App\Models\Poll;
use App\Models\Event;
use App\Models\Option;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;

class PollController extends Controller
{
    public function store(Request $request)
    {
        // Validation
        $validated = $request->validate([
            'event_id' => 'required|exists:event,id',
            'question' => 'required|string|max:255',
            'options' => 'required|array|min:2|max:6',
            'options.*' => 'required|string|max:255'
        ]);

        if (\Auth::guard('admin')->check()) $user_check = \Auth::guard('admin')->getUser();
        else $user_check = Auth::user();

        if ($user_check->cannot('createPoll',  Event::findOrFail($validated['event_id']))) {
            return redirect()->route('unauthorized');
        }

        $poll = Poll::create($validated);
        $options = array_map(function ($option) use ($poll) {
            return ['name' => $option, 'poll_id' => $poll->id];
        }, $validated['options']);
        Option::insert($options);

        return redirect()->back()->with('success', 'Poll created successfully!');
    }

    public function destroy(int $id)
    {
        $poll = Poll::findOrFail($id);

        if (\Auth::guard('admin')->check()) $user_check = \Auth::guard('admin')->getUser();
        else $user_check = Auth::user();

        if ($user_check->cannot('delete',  $comment)) {
            return redirect()->route('unauthorized');
        }
        
        $poll->delete();
        return redirect()->back()->with('success', 'Poll deleted successfully!');
    }
}
