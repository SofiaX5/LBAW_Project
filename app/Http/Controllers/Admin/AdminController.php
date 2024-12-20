<?php

namespace App\Http\Controllers\Admin;

use App\Models\Admin;
use App\Models\Tag;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;


class AdminController extends Controller
{

    public function show(string $id)
    {
        $admin = Admin::find($id);
        if (\Auth::guard('admin')->getUser()->can('view',  $admin)) {
            if ($admin) {
                return view('pages.admin_profile', ['admin' => $admin]);
            } else {
                return redirect()->route('login.form');
            }
        }
    }

    public function edit(string $id)
    {
        $admin = Admin::find($id);
        if (\Auth::guard('admin')->getUser()->can('edit',  $admin)) {
            return view('pages.editAdminProfile', ['admin' => $admin, 
                                       'old' => ['name' => $admin->name, 
                                                 'username' => $admin->username,
                                                 'email' => $admin->email,
                                                 'password' => $admin->password ] ]);
        }
    }


    public function update(Request $request, string $id)
    {
        $admin = Admin::find($id);        
        if (\Auth::guard('admin')->getUser()->can('update',  $admin)) {
            $request->validate([
                'name' => 'required|string|max:255',
                'username' => 'required|string|max:255|unique:admin,username,' . $id,
                'email' => 'required|email|max:255|unique:admin,email,' . $id,
                'new-password' => 'nullable|min:8|string',
            ]);

            if (!$admin) return redirect()->route('login.form');

            // Update data
            $admin->name = $request->input('name');
            $admin->username= $request->input('username'); 
            $admin->email = $request->input('email');

            if (!empty($request->input('new-password'))) {
                $admin->password = Hash::make($request->input('new-password'));
            }

            $admin->save();
            return redirect()->route('admin.profile.show', ['id' => $admin->id])
                            ->with('success', 'Profile updated successfully!');
    }
    }

}
