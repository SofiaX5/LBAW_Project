<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Event;
use App\Traits\ImageTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class CommentController extends Controller
{

    public function store(Request $request)
    {
        $request->validate([
            'author_id' => 'required|integer',
            'event_id' => 'required|integer',
            'comment' => 'required|string|max:1000'
        ]);

        $event = Event::find($request->event_id);

        if (\Auth::guard('admin')->check()) {
            $user_check = \Auth::guard('admin')->getUser();
        } else {
            $user_check = Auth::user();
        } 

        if ($user_check->cannot('create',  $event)) {
            return redirect()->route('unauthorized');
        }

        $comment = Comment::create([
            'author_id' => $request->author_id,
            'event_id' => $request->event_id,
            'content' => $request->comment,
            'date_time' => new \DateTime(),
        ]);

        if ($request->hasFile('comment_image')) { 
            $url = ImageTrait::createImage($request, 'comment_image');
            $comment->image()->create(['url' => $url]);
            
        }

        return redirect()->back()->with('success', 'Comment posted');
    }

    public function update(Request $request, int $id)
    {

        $request->validate([
            'new_comment' => 'required|string|max:1000'
        ]);

        $comment = Comment::find($id);
        if (!$comment) return redirect()->back()->with('error', 'Comment not found.');

        if (\Auth::guard('admin')->check()) {
            $user_check = \Auth::guard('admin')->getUser();
        } else {
            $user_check = Auth::user();
        } 

        if ($user_check->cannot('update',  $comment)) {
            return redirect()->route('unauthorized');
        }

        $comment->update([
            'content' => $request->new_comment,
        ]);

        $comment->save();

        return response()->json([
            'success' => true,
        ]);
    }

    public function destroy(int $id)
    {
        $comment = Comment::find($id);
        if (!$comment) return redirect()->back()->with('error', 'Comment not found.');

        if (\Auth::guard('admin')->check()) {
            $user_check = \Auth::guard('admin')->getUser();
        } else {
            $user_check = Auth::user();
        } 

        if ($user_check->cannot('delete',  $comment)) {
            return redirect()->route('unauthorized');
        }

        if (!empty($comment->image->url)) {
            ImageTrait::destroyImage($comment->image->url);
        }

        foreach ($comment->replies()->get() as $reply) {
            $this->destroy($reply->id);
        }

        if ($comment->parent()->first() != NULL) {
            $comment->parent()->first()->deleteReply($id);
        }
    
        $comment->delete();
        
        if (Auth::guard('admin')->check()) {
            return redirect()->route('admin.events.show', ['id' => $comment->event_id]);
        }
        return redirect()->back()->with('success', 'Comment deleted');
    }

    public function vote(int $id) {
        
        $comment = Comment::find($id);
        if (!$comment) return redirect()->back()->with('error', 'Comment not found.');

        if (\Auth::guard('admin')->check()) {
            $user_check = \Auth::guard('admin')->getUser();
        } else {
            $user_check = Auth::user();
        } 

        if ($user_check->cannot('vote',  $comment)) {
            return redirect()->route('unauthorized');
        }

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
        if (!$comment) return redirect()->back()->with('error', 'Comment not found.');
        
        if (\Auth::guard('admin')->check()) {
            $user_check = \Auth::guard('admin')->getUser();
        } else {
            $user_check = Auth::user();
        } 

        if ($user_check->cannot('reply',  $comment)) {
            return redirect()->route('unauthorized');
        }

        $reply = Comment::create([
            'author_id' => $request->author_id,
            'event_id' => $request->event_id,
            'content' => $request->comment,
            'date_time' => new \DateTime(),
        ]);

        $comment->addReply($reply->id);

        return redirect()->back()->with('success', 'Comment replied');

    }
}
