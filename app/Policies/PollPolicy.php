<?php

namespace App\Policies;

use App\Models\Poll;
use App\Models\User;
use App\Models\Admin;
use App\Models\Event;

use App\Interfaces\UserInterface;

use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Support\Facades\Auth;

class PollPolicy
{
    public function createPoll(UserInterface $user, Event $event): bool
    {
        if ($user->isAdmin()) return false;
        
        return $user->id == $event->host_id;
    }

    public function delete(UserInterface $user, Poll $poll): bool
    {
        if ($user->isAdmin()) return true;
        return $user->id == $poll->event->host_id;
    }

    public function answer(UserInterface $user, Poll $poll): bool
    {
        if ($user->isAdmin()) return false;
        $hasAnswered = $poll->answered($user->id);
        $is_attendee = $poll->event->attendees->contains('id', $user->id);
        return Auth::check() && !$hasAnswered && $is_attendee;
    }
}
