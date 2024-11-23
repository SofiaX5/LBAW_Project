<?php

namespace App\Traits;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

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
        // Validation 
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username,' . $id,
            'email' => 'required|email|max:255|unique:users,email,' . $id,
        ]);

        $user = User::find($id);
        

        // Update data
        $user->name = $request->input('name');
        $user->username= $request->input('username'); 
        $user->email = $request->input('email');


        // IN PROGRESS --------------------
        if (!empty($request->input('new-password'))) {
            $user->password = Hash::make($request->input('new-password'));
        }

        $user->save();

        return redirect()->route('profile', ['id' => $user->id])
                        ->with('success', 'Profile updated successfully!');
    }

}
