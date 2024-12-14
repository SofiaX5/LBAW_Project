<?php

namespace App\Policies;

use App\Models\User;

use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Support\Facades\Auth;

class UserPolicy
{
    use HandlesAuthorization;

    public function edit(User $auth_user, User $user)
    {
      return $auth_user->id == $user->id;
    }

    public function update(User $auth_user, User $user) {
      return $auth_user->id == $user->id;
    }

    public function delete(User $auth_user, User $user) {
      return $auth_user->id == $user->id;
    }
    
    public function myEvents(User $auth_user, User $user) {
      return $auth_user->id == $user->id;
    }

    public function reportVerified(User $auth_user, User $user) {
      return $auth_user->id == $user->id;
    }

    public function notifications(User $auth_user, User $user) {
      return $auth_user->id == $user->id;
    }
    
    public function submitAppeal(User $authUser, User $user)
    {
        return $user->blocked;
    }


}