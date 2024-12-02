<?php

namespace App\Http\Controllers\Admin;

use App\Models\Admin;
use App\Models\Tag;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $admin = Admin::find($id);
        $tags = Tag::all();
        if ($admin) {
            return view('pages.admin_profile', compact('admin', 'tags'));
        } else {
            return redirect()->route('login.form');
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $admin = Admin::find($id);
        return view('pages.editAdminProfile', ['admin' => $admin, 
                                       'old' => ['name' => $admin->name, 
                                                 'username' => $admin->username,
                                                 'email' => $admin->email,
                                                 'password' => $admin->password ] ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // Validation 
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username,' . $id,
            'email' => 'required|email|max:255|unique:users,email,' . $id,
        ]);

        $admin = Admin::find($id);
        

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

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
