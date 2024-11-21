<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

use Illuminate\View\View;

class LoginController extends Controller
{

    /**
     * Display a login form.
     */
    public function showLoginForm()
    {
        //if (Auth::check()) {
        //    return redirect('/profile');
        //} else {
            return view('auth.login');
        //}
    }   

    /**
     * Handle an authentication attempt.
     */
    public function authenticate(Request $request): RedirectResponse
    {
        
        $credentials = $request->validate([
            'email' => 'required_without:username|email',
            'username' => 'required_without:email|string',
            'password' => ['required'],
        ]);
        
        $isAdmin = DB::table('admin')->where('username', $credentials['username'])->exists();

        if (Auth::attempt($credentials, $request->filled('remember'))) {
            $request->session()->regenerate();
            if ($isAdmin) {
                return redirect()->intended('/admin/user-accounts');
            }
            $userId = Auth::user()->id;
            return redirect()->route('profile', ['id' => $userId]);
        }
 
        return back()->withErrors([
            'email' => 'Invalid credentials. Please try again.',
        ])->onlyInput('email');
    }

    /**
     * Log out the user from application.
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login.form')
            ->withSuccess('You have logged out successfully!');
    } 
}
