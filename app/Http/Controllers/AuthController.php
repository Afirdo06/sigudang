<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        if (config('gudang.sso_only')) {
            return redirect()->route('login')->withErrors(['sso' => 'Login hanya lewat SSO.']);
        }

        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (! Auth::attempt($credentials + ['is_active' => true])) {
            return back()->withErrors(['email' => 'Email atau password salah, atau akun nonaktif.'])->onlyInput('email');
        }

        $request->session()->regenerate();
        ActivityLog::record('login', 'Masuk ke sistem');

        return redirect()->intended('/');
    }

    public function logout(Request $request)
    {
        ActivityLog::record('logout', 'Keluar dari sistem');
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
