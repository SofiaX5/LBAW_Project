<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

use Illuminate\View\View;

use App\Models\User;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        if (Auth::check()) {
            return redirect()->back()->with('error', 'You need to logout first');
        } 
        if (Auth::guard('admin')->check()){
            return redirect()->back()->with('error', 'You need to logout first');
        }
            
        return view('auth.register');
    }


    public function processRegistration(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:250',
            'username' => 'required|max:20|unique:users',
            'email' => 'required|email|max:250|unique:users',
            'password' => 'required|min:8|confirmed'
        ]);

        User::create([
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'profile_image' => "profile_images/profile.png",
        ]);

        $credentials = $request->only('email', 'password');
        Auth::attempt($credentials);
        $request->session()->regenerate();
        $userId = Auth::user()->id;
        return redirect()->route('users.show', ['id' => $userId]);
    }
}
