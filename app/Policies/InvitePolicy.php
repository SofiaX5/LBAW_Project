<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Event;
use App\Models\Invite;

use App\Interfaces\UserInterface;

class InvitePolicy
{
    public function getPending(UserInterface $user): bool
    {
        if ($user->isAdmin()) return false;
        return true;
    }
}
