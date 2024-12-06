<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Http\Request;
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
            'update_comment' => 'required|string|max:1000'
        ]);

        $comment = Comment::find($id);
        
        $this->authorize('update', $comment);

        $comment->update([
            'content' => $request->update_comment,
        ]);

        $comment->save();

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
        
        return redirect()->route('events.show', ['id' => $comment->event_id]);   
    }

    public function vote(Request $request) {
        
    }
}
