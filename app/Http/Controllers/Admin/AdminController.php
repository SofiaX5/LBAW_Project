<?php

namespace App\Http\Controllers\Admin;

use App\Models\Admin;
use App\Models\Tag;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdminController extends Controller
{

    public function show(string $id)
    {
        $admin = Admin::find($id);
        //  $this->authorize('view', $admin);
        
        if ($admin) {
            return view('pages.admin_profile', ['admin' => $admin]);
        } else {
            return redirect()->route('login.form');
        }
    }

    public function edit(string $id)
    {
        $admin = Admin::find($id);
        //$this->authorize('edit', $admin);
        return view('pages.editAdminProfile', ['admin' => $admin, 
                                       'old' => ['name' => $admin->name, 
                                                 'username' => $admin->username,
                                                 'email' => $admin->email,
                                                 'password' => $admin->password ] ]);
    }


    public function update(Request $request, string $id)
    {
        $admin = Admin::find($id);        
        //$this->authorize('update', $admin);
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username,' . $id,
            'email' => 'required|email|max:255|unique:users,email,' . $id,
            'password' => 'required|min:8|confirmed',
        ]);

        // Update data
        $admin->name = $request->input('name');
        $admin->username= $request->input('username'); 
        $admin->email = $request->input('email');

        // IN PROGRESS --------------------
        if (!empty($request->input('new-password'))) {
            $admin->password = Hash::make($request->input('new-password'));
        }

        $admin->save();
        return redirect()->route('admin.profile.show', ['id' => $admin->id])
                        ->with('success', 'Profile updated successfully!');
    }
}
