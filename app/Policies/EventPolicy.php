<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Event;

use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Support\Facades\Auth;

class EventPolicy
{
    public function view(User $user, Event $event){
      if ($event->is_public) {
          return true;
      }
      return $user->id == $event->host_id;
    }
    
    public function create(User $auth_user){
      return Auth::check();
    }

    public function delete(User $user, Event $event){
      return $user->id == $event->host_id; 
    }

    public function edit(User $user, Event $event){
      return $user->id == $event->host_id; 
    }

    public function update(User $user, Event $event){
      return ($user->id == $event->host_id);
    }

    /* 
    $this->authorize('search', Event::class);

    public function search(User $user, Event $event)
    {
      return ($user->id == Auth::user()->id && $user->id == $event->host_id);
    }
    */

}