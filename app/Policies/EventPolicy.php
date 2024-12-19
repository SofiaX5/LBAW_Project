<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Event;
use App\Models\Admin;

use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Support\Facades\Auth;

use App\Interfaces\UserInterface;

class EventPolicy
{
    public function create(UserInterface $auth_user)
    {
        if ($auth_user->isAdmin()) {
            return false;
        }
        return Auth::check();
    }

    public function delete(UserInterface $auth_user, Event $event)
    {
        if ($auth_user->isAdmin()) {
            return true;
        }
        return $auth_user->id == $event->host_id && !((new \DateTime()) > $event->date_time);
    }

    public function createPoll(UserInterface $auth_user, Event $event)
    {
        if ($auth_user->isAdmin()) {
            return false;
        }
        return $auth_user->id == $event->host_id;
    }

    public function edit(UserInterface $auth_user, Event $event)
    {   
        if ($auth_user->isAdmin()) {
            return true;
        }
        return $auth_user->id == $event->host_id && !((new \DateTime()) > $event->date_time);
    }

    public function manageAttendees(UserInterface $auth_user, Event $event)
    {
        if ($auth_user->isAdmin()) {
            return false;
        }
        return $auth_user->id == $event->host_id;
    }

    public function update(UserInterface $auth_user, Event $event)
    {
        if ($auth_user->isAdmin()) {
            return true;
        }
        return $auth_user->id == $event->host_id && !((new \DateTime()) > $event->date_time);
    }

    public function isAttendee(UserInterface $auth_user, Event $event) {
        if ($auth_user->isAdmin()) {
            return false;
        }
        return $event->attendees()->where('attendee_id', '=', $auth_user->id)->first() != NULL;
    }

    public function notHost(UserInterface $auth_user, Event $event) {
        if ($auth_user->isAdmin()) {
            return false;
        }
        return $auth_user->id != $event->host_id;
    }

    public function view(?UserInterface $auth_user, Event $event) {
        if ($auth_user?->isAdmin()) {
            return true;
        }
        $is_attendee = $event->attendees()->where('attendee_id', '=', $auth_user?->id)->first() != NULL;
        return !$event->private || $is_attendee || $event->host_id == $auth_user?->id;
    }

    public function changeAttendance(UserInterface $auth_user, Event $event) : bool {
        return !((new \DateTime()) > $event->date_time);
    }
    
    public function index(?UserInterface $auth_user){
        if ($auth_user?->isAdmin()) {
            return false;
        }
        if (Auth::check() && Auth::user()->blocked){ 
            return false;
        }
        return true;
    }


}