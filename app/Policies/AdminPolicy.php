<?php

namespace App\Policies;

use App\Models\Admin;

use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Support\Facades\Auth;

class AdminPolicy
{
    use HandlesAuthorization;
    
    public function view(Admin $authAdmin, Admin $admin){
        dd($admin);
        return $authAdmin->id === $admin->id ; 
    }

    public function edit(Admin $authAdmin, Admin $admin){
        return $authAdmin->id === $admin->id ; 
    }

    public function update(Admin $authAdmin, Admin $admin){
        return $authAdmin->id === $admin->id ; 
    }

}