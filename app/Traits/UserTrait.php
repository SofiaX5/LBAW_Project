<?php

namespace App\Traits;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;


trait UserTrait
{
    public function ShowUserAccount(int $id){
        
        $user = User::find($id);
        if ($user) {
            return view('pages.profile', ['user' => $user]);    
        } else {
            // TRATAR ERRO
            
        }
    }

    public function EditUserAccount(int $id){
        $user = User::find($id);
        return view('pages.editProfile', ['user' => $user, 
                                       'old' => ['name' => $user->name, 
                                                 'username' => $user->username,
                                                 'email' => $user->email,
                                                 'password' => $user->password ] ]);
    }

    public function UpdateUserAccount(Request $request, int $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username,' . $id,
            'email' => 'required|email|max:255|unique:users,email,' . $id,
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $user = User::find($id);
        
        $user->name = $request->input('name');
        $user->username= $request->input('username'); 
        $user->email = $request->input('email');

        // Falta validation da password
        if (!empty($request->input('new-password'))) {
            $user->password = Hash::make($request->input('new-password'));
        }

        if ($request->hasFile('profile_image')) {
            // Delete image, if not default
            /*
            if ($user->image != "storage/app/public/profile_images/profile.png") {
                Storage::delete($user->profile_image);
            }
            
    
            $path = $request->file('profile_image')->store('images', 'public'); 
            $user->image = $path;
            */
            
            $url = $request->file('profile_image')->store('profile_images', 'public');

            if ($user->image) {
                Storage::delete($user->image);

                $user->image->update(['url' => $url]);
            } else {
                $user->image()->create(['url' => $url]);
            }

            
        }

        $user->save();
    }
    
}
