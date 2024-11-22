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
            //return redirect(route('profile', ['id' => Auth::user()->id]));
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
            'email' => 'required_without:username|email',
            'username' => 'required_without:email|string',
            'password' => ['required'],
        ]);
        
        $isAdmin = DB::table('admin')->where('username', $credentials['username'])->exists();

        if (!$isAdmin) {
            if (Auth::attempt(['email' => $credentials['email'], 'password' => $credentials['password']], $request->filled('remember'))) {
                $request->session()->regenerate();
                return redirect()->route('profile', ['id' => Auth::user()->id]);
            }
        } else {
            $admin = DB::table('admin')->where('username', $credentials['username'])->first();
            if ($admin && Hash::check($credentials['password'], $admin->password)) {
                $request->session()->regenerate();
                return redirect()->route('admin_profile', ['id' => $admin->id]);
            }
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
