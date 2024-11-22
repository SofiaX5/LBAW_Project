<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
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
    public function show(int $id)
    {
        $user = User::find($id);

        if ($user) {
            return view('pages.profile', ['user' => $user]);    
        } else {
            // TRATAR ERRO
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(int $id)
    {
        $user = User::find($id);
        return view('pages.editProfile', ['user' => $user, 
                                       'old' => ['name' => $user->name, 
                                                 'username' => $user->username,
                                                 'email' => $user->email,
                                                 'password' => $user->password ] ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, int $id)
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

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        //
    }
}
