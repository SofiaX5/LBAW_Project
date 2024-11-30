<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Event;

use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Support\Facades\Auth;

class EventPolicy
{

    public function create(User $auth_user)
    {
      return (Auth::check());
    }

    public function delete(User $auth_user, Event $event)
    {
      return $auth_user->id == $event->host_id;
    }


    public function edit(User $auth_user, Event $event)
    {
      return $auth_user->id == $event->host_id;
    }

    public function update(User $auth_user, Event $event)
    {
      return ($auth_user->id == $event->host_id);
      // return ($auth_user->id == $event->host_id) || Auth::guard('admin')->check(); -> PORQUE NÃO FUNCIONA?
    }

    /* 
    $this->authorize('search', Event::class);

    public function search(User $user, Event $event)
    {
      return ($user->id == Auth::user()->id && $user->id == $event->host_id);
    }
    */

}