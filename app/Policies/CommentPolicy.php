<?php

namespace App\Policies;

use App\Models\Comment;
use App\Models\User;
use App\Models\Event;
use Illuminate\Auth\Access\Response;

use App\Interfaces\UserInterface;

class CommentPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(UserInterface $user): bool
    {
        //
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(UserInterface $user, Comment $comment): bool
    {
        //
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(UserInterface $user, Event $event): bool
    {
        if ($user->isAdmin()) return false;

        $is_attendee = $event->attendees()->where('attendee_id', '=', $user->id)->first() != NULL;
        $is_host = $event->host_id == $user->id;
        return $is_attendee || $is_host;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(UserInterface $user, Comment $comment): bool
    {
        if ($user->isAdmin()) return true;

        return $user->id == $comment->author_id;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(UserInterface $user, Comment $comment): bool
    {   
        if ($user->isAdmin()) return true;
        
        $event = Event::find($comment->event_id);
        $is_author = $user->id == $comment->author_id;
        $is_host = $event->host_id == $user->id;
        return $is_author || $is_host;
    }

    public function vote(UserInterface $user, Comment $comment) : bool {
        
        if ($user->isAdmin()) return false;
        
        $event = Event::find($comment->event_id);
        $is_attendee = $event->attendees()->where('attendee_id', '=', $user->id)->first() != NULL;
        $is_host = $event->host_id == $user->id;
        return $is_attendee || $is_host;
    }

    public function reply(UserInterface $user, Comment $comment) : bool {
        
        if ($user->isAdmin()) return false;
        // sleep(3);
        $event = Event::find($comment->event_id);
        $is_attendee = $event->attendees()->where('attendee_id', '=', $user->id)->first() != NULL;
        $is_host = $event->host_id == $user->id;
        return $is_attendee || $is_host;
    }
}
