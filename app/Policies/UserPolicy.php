<?php

namespace App\Policies;

use App\Models\User;

use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Support\Facades\Auth;

class UserPolicy
{
    use HandlesAuthorization;
    
    public function view(User $auth_user)
    {
      return (Auth::check());
    }

    public function edit(User $auth_user, User $user)
    {
      return $auth_user->id == $user->id && Auth::check();
    }

    public function update(User $auth_user, User $user) {
      return $auth_user->id == $user->id && Auth::check();
    }

    public function delete(User $auth_user, User $user) {
      return $auth_user->id == $user->id && Auth::check();
    }

}