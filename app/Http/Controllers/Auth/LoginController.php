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
        //if (Auth::check()) {
            //return redirect(route('profile', ['id' => Auth::user()->id]));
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

    // Verificar se é admin (usando o guard 'admin')
    if (Auth::guard('admin')->attempt(
        ['username' => $credentials['username'], 'password' => $credentials['password']],
        $request->filled('remember')
    )) {
        $request->session()->regenerate();
        return redirect()->route('admin_profile', ['id' => Auth::guard('admin')->id()]);
    }

    // Caso não seja admin, tentar autenticar como usuário padrão
    if (Auth::attempt(
        ['email' => $credentials['email'], 'password' => $credentials['password']],
        $request->filled('remember')
    )) {
        $request->session()->regenerate();
        return redirect()->route('profile', ['id' => Auth::user()->id]);
    }

    // Retornar erro de autenticação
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
