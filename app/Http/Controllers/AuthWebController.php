<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthWebController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (! Auth::guard('guru')->attempt($request->only('email', 'password'))) {
            return back()->withErrors(['email' => 'Email atau password salah.']);
        }

        $request->session()->regenerate();

        $guru = Auth::guard('guru')->user();

        if ($guru->is_admin) {
            return redirect()->route('guru.index');
        }

        if ($guru->kelasWali()->exists()) {
            return redirect()->route('wali.dashboard');
        }

        Auth::guard('guru')->logout();

        return back()->withErrors([
            'email' => 'Akun ini tidak punya akses ke web. Gunakan aplikasi mobile.',
        ]);
    }

    public function logout(Request $request)
    {
        Auth::guard('guru')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}