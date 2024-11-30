<?php

namespace App\Http\Controllers\Admin;

use App\Traits\UserTrait;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AdminUserController extends Controller
{
    use UserTrait;

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = $request->input('query');

        $users = User::when($query, function ($queryBuilder) use ($query) {
            $queryBuilder->where('name', 'like', "%{$query}%")
                        ->orWhere('username', 'like', "%{$query}%")
                        ->orWhere('email', 'like', "%{$query}%");
        })->paginate(10); 

        return view('pages.adminUsers', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pages.adminCreateUser');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:250',
            'username' => 'required|max:250|unique:users',
            'email' => 'required|email|max:250|unique:users',
            'password' => 'required|min:8|confirmed'
        ]);

        $user = User::create([
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'profile_image' => "profile_images/profile.png",
        ]);

        $userId = $user->id;
        return redirect()->route('admin.users.show', ['id' => $userId]);
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id)
    {
        return $this->ShowUserAccount($id);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(int $id)
    {
        return $this->EditUserAccount($id);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, int $id)
    {
      $this->UpdateUserAccount($request, $id);
      $user = User::find($id);
      return redirect()->route('admin.users.show', ['id' => $id])
                        ->with('success', 'Profile updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id)
    {
        $user = User::find($id);
        try {
            $user->delete();
            return redirect()->route('admin.users.index')
                             ->with('success', 'User deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->route('admin.users.index')
                             ->with('error', 'An error occurred while deleting the user.');
        }
    }
}
