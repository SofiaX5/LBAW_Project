<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Event;

use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Support\Facades\Auth;

class EventPolicy
{

    public function create(User $user)
    {
      return $user->id == Auth::user()->id;
    }

    public function delete(User $user, Event $event)
    {
      return ($user->id == Auth::user()->id && $user->id == $event->host_id);
    }


    public function edit(User $user, Event $event)
    {
      dd(Auth::guard('admin')->check());
      return (($user->id == Auth::user()->id) || Auth::guard('admin')->check());
    }

    public function update(User $user, Event $event)
    {
      
      return (($user->id == Auth::user()->id && $user->id == $event->host_id) || Auth::guard('admin')->check());
    }

    public function search(User $user, Event $event)
    {
      return ($user->id == Auth::user()->id && $user->id == $event->host_id);
    }

}