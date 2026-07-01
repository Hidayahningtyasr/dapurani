<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Debug before attempt
        \Log::info('Login attempt', ['email' => $request->email]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            
            $user = Auth::user();
            
            // Debug login success
            \Log::info('Login successful', [
                'user_id' => $user->id,
                'email' => $user->email,
                'role' => $user->role,
                'is_admin' => $user->is_admin
            ]);
            
            // Redirect admin/pemilik users to admin dashboard
            if ($user->is_admin || $user->role === 'pemilik') {
                return redirect()->intended(route('admin.dashboard'));
            }

            // Redirect regular users to home
            return redirect()->intended(route('home'));
        }

        // Debug login failed
        \Log::warning('Login failed', ['email' => $request->email]);

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
