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

    public function index(Request $request){
        $query = $request->input('query');

        $users = User::when($query, function ($queryBuilder) use ($query) {
            $queryBuilder->where('name', 'like', "%{$query}%")
                        ->orWhere('username', 'like', "%{$query}%")
                        ->orWhere('email', 'like', "%{$query}%");
        })->paginate(10); 

        return view('pages.adminUsers', compact('users', 'query'));
    }

    public function create(){
        return view('pages.adminCreateUser');
    }

    public function store(Request $request){
        $request->validate([
            'name' => 'required|string|max:250',
            'username' => 'required|max:20|unique:users',
            'email' => 'required|email|max:250|unique:users',
            'password' => '|min:8|confirmed'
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

    public function show(int $id)
    {
        return $this->ShowUserAccount($id); // Use of user trait
    }

    public function edit(int $id)
    {
        return $this->EditUserAccount($id); // Use of user trait
    }

    public function update(Request $request, int $id)
    {
      $this->UpdateUserAccount($request, $id); // Use of user trait
      return redirect()->route('admin.users.show', ['id' => $id])
                        ->with('success', 'Profile updated successfully!');
    }

    public function destroy(int $id)
    {
        $user = User::find($id);
        if (!$user) return redirect()->back()->with('error', 'User not found.');

        // Delete user
        try {
            $user->delete();
            return redirect()->back()
                             ->with('success', 'User deleted successfully.');
        } catch (\Exception $e) {
            dd($e);
            return redirect()->back()
                             ->with('error', 'An error occurred while deleting the user.');
        }
    }

    public function block(int $id){
        $user = User::find($id);
        if (!$user) return redirect()->back()->with('error', 'Report not found.');      

        if ($user->blocked) return redirect()->back()
                                        ->with('error', 'User already blocked.');
        $user->blocked = true;
        $user->save();

        return redirect()->back()
                    ->with('success', 'User blocked with success.');
    }
}
