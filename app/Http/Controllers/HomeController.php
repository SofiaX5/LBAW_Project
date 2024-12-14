<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Event;
use Illuminate\Support\Facades\Auth;
use App\Traits\EventTrait;


class HomeController extends Controller
{

    public function redirectBasedOnAuth()
    {
        if (Auth::guard('admin')->check()) { // Admin cant go into home
            return redirect()->route('admin.profile.show', ['id' => Auth::guard('admin')->id()]);
        }

        return redirect('/home');
    }

    
    
}
