<?php

namespace App\Traits;

use App\Models\User;
use App\Traits\ImageTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;


trait UserTrait
{
    public function ShowUserAccount(int $id)
    {
        $user = User::find($id);
        if ($user) {
            if (!Auth::guard('admin')->check() && $id == Auth::user()->id) { // Check own user to pass info to calendar
                $eventsAttend = $user->futureEvents()->withCount('attendees')->get();
                $eventsAttended = $user->pastEvents()->withCount('attendees')->get();
                return view('pages.profile', ['user' => $user, 'error' => false, 'eventsAttend' => $eventsAttend, 'eventsAttended' => $eventsAttended]);
            }
            return view('pages.profile', ['user' => $user, 'error' => false]);    
        } else {
            return view('pages.profile', ['user' => $user, 'error' => true]); 
        }
    }

    public function EditUserAccount(int $id)
    {
        $user = User::find($id);
        if (!$user) return redirect()->back()->with('error', 'User not found.');
        return view('pages.editProfile', ['user' => $user, 
                                       'old' => ['name' => $user->name, 
                                                 'username' => $user->username,
                                                 'email' => $user->email,
                                                 'password' => $user->password ] ]);
    }

    public function UpdateUserAccount(Request $request, int $id)
    {
        // Validation
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username,' . $id,
            'email' => 'required|email|max:255|unique:users,email,' . $id,
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'new-password' => 'nullable|string|min:8',
        ]);

        $user = User::find($id);
        if (!$user) return redirect()->back()->with('error', 'User not found.');

        $user->name = $request->input('name');
        $user->username= $request->input('username'); 
        $user->email = $request->input('email');

        if (!empty($request->input('new-password'))) {
            $user->password = Hash::make($request->input('new-password'));
        }

        // Update/Create user image if received on request
        if ($request->hasFile('profile_image')) { 
            if ($user->image) {
                $url = ImageTrait::updateImage($request, 'profile_image', $user->image->url, $id);
            } else {
                $url = ImageTrait::createImage($request, 'profile_image', $id);
            }
        }

        $user->save();
    }
    
}
