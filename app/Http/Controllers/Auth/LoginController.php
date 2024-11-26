<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class LoginController extends Controller
{

    /**
     * Display a login form.
     */
    public function showLoginForm()
    {
        if (Auth::check()) {
            return redirect(route('users.profile', ['id' => Auth::user()->id]));
        } else {

            return view('auth.login');
        }
    }   

    /**
     * Handle an authentication attempt.
     */
    public function authenticate(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'login' => 'required|string', 
            'password' => 'required|string',
        ]);

        $login = $credentials['login'];
        $password = $credentials['password'];
        $identifier = filter_var($login, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        // Admin
        if (Auth::guard('admin')->attempt(
            [$identifier => $login,  'password' => $password], $request->has('remember')
        )) {
            $request->session()->regenerate();
            return redirect()->route('admin.profile.show', ['id' => Auth::guard('admin')->id()]);
        }
    
        // User
        if (Auth::attempt(
            [$identifier => $login,  'password' => $password], $request->has('remember')
        )) {
            $request->session()->regenerate();
            return redirect()->route('users.profile', ['id' => Auth::user()->id]);
        }
    
        return back()->withErrors([
            'login' => 'Invalid credentials. Please try again.',
        ])->onlyInput('login');
    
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
