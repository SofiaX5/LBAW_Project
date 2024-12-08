<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use App\Models\Event;

class CommentController extends Controller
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
        $request->validate([
            'author_id' => 'required|integer',
            'event_id' => 'required|integer',
            'comment' => 'required|string|max:1000'
        ]);

        $event = Event::find($request->event_id);
        $this->authorize('create', $event);

        Comment::create([
            'author_id' => $request->author_id,
            'event_id' => $request->event_id,
            'content' => $request->comment,
            'date_time' => new \DateTime(),
        ]);

        return redirect()->route('events.show', ['id' => $request->event_id]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Comment $comment)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Comment $comment)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, int $id)
    {

        $request->validate([
            'new_comment' => 'required|string|max:1000'
        ]);

        $comment = Comment::find($id);
        
        $this->authorize('update', $comment);

        $comment->update([
            'content' => $request->new_comment,
        ]);

        $comment->save();

        return response()->json([
            'success' => true,
        ]);
        
        if (Auth::guard('admin')->check()) {
            return redirect()->route('admin.events.show', ['id' => $comment->event_id]);
        }
        return redirect()->route('events.show', ['id' => $comment->event_id]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, int $id)
    {
        $comment = Comment::find($id);
        $this->authorize('delete', $comment);
    
        $comment->delete();
        
        if (Auth::guard('admin')->check()) {
            return redirect()->route('admin.events.show', ['id' => $comment->event_id]);
        }
        return redirect()->route('events.show', ['id' => $comment->event_id]);   
    }

    public function vote(Request $request, int $id) {
        
        $comment = Comment::find($id);
        $this->authorize('vote', $comment);

        $user = Auth::user();

        $already_voted = $comment->votes()->where('voter_id', '=', $user->id)->first() != NULL;

        if ($already_voted) $comment->unvote($user->id);
        else $comment->vote($user->id);

        return response()->json([
            'success' => true,
            'count' => count($comment->votes),
        ]);
    }

    public function reply(Request $request, int $id)
    {
        $request->validate([
            'author_id' => 'required|integer',
            'event_id' => 'required|integer',
            'comment' => 'required|string|max:1000'
        ]);

        $comment = Comment::find($id);
        $this->authorize('reply', $comment);

        $reply = Comment::create([
            'author_id' => $request->author_id,
            'event_id' => $request->event_id,
            'content' => $request->comment,
            'date_time' => new \DateTime(),
        ]);

        $comment->addReply($reply->id);

        return redirect()->route('events.show', ['id' => $request->event_id]);
    }
}
