<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function processLogin(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended('dashboard');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function dashboard()
    {
        return view('dashboard');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }

    public function ssoLogout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        // Setelah logout global, kembalikan ke form login SSO dengan pesan
        return redirect('/login')->with('status', 'Anda telah berhasil logout dari semua sistem.');
    }

    public function redirectApp($app_id)
    {
        $user = Auth::user();
        $application = \App\Models\Application::findOrFail($app_id);

        if (!$user->is_super_admin && !$user->applications->contains($app_id)) {
            abort(403, 'Anda tidak memiliki akses ke aplikasi ' . $application->name);
        }
        
        $payload = [
            'id' => $user->id,
            'email' => $user->email,
            'name' => $user->name,
            'department' => $user->department,
            'role' => $user->role,
            'expires_at' => now()->addMinutes(1)->timestamp,
        ];

        $token = \Illuminate\Support\Facades\Crypt::encryptString(json_encode($payload));
        
        // Ensure the URL ends correctly for query string appending
        $separator = parse_url($application->callback_url, PHP_URL_QUERY) ? '&' : '?';
        $redirectUrl = $application->callback_url . $separator . 'token=' . urlencode($token);

        return redirect($redirectUrl);
    }

    // --- REGISTRATION ---
    public function showRegister()
    {
        return view('auth.register');
    }

    public function processRegister(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'department' => ['nullable', 'string', 'max:255'],
            'dept' => ['nullable', 'string', 'max:255'],
            'emp_id' => ['nullable', 'string', 'max:255'],
            'title' => ['nullable', 'string', 'max:255'],
            'plant' => ['nullable', 'array'],
            'role' => ['nullable', 'string', 'in:user,purchasing,admin'],
        ]);

        // Convert plant array to comma-separated string
        $plantString = $request->plant ? implode(', ', $request->plant) : null;

        $user = \App\Models\User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => \Illuminate\Support\Facades\Hash::make($request->password),
            'department' => $request->department ?? $request->dept,
            'emp_id' => $request->emp_id,
            'title' => $request->title,
            'plant' => $plantString,
            'role' => $request->role ?? 'user',
        ]);

        // Otomatis berikan akses ke semua aplikasi yang berstatus Public untuk akun baru
        $publicAppIds = \App\Models\Application::where('is_public', true)->pluck('id');
        if ($publicAppIds->isNotEmpty()) {
            $user->applications()->syncWithoutDetaching($publicAppIds);
        }

        Auth::login($user);

        return redirect()->route('dashboard');
    }

    // --- FORGOT PASSWORD ---
    public function showForgotPassword()
    {
        return view('auth.forgot-password');
    }

    public function sendResetLinkEmail(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $status = \Illuminate\Support\Facades\Password::broker()->sendResetLink(
            $request->only('email')
        );

        return $status == \Illuminate\Support\Facades\Password::RESET_LINK_SENT
                    ? back()->with(['status' => __($status)])
                    : back()->withErrors(['email' => __($status)]);
    }

    public function showResetPassword(Request $request, $token = null)
    {
        return view('auth.reset-password')->with(
            ['token' => $token, 'email' => $request->email]
        );
    }

    public function processResetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|min:8|confirmed',
        ]);

        $status = \Illuminate\Support\Facades\Password::broker()->reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, $password) {
                $user->forceFill([
                    'password' => \Illuminate\Support\Facades\Hash::make($password)
                ])->setRememberToken(\Illuminate\Support\Str::random(60));

                $user->save();

                \Illuminate\Support\Facades\Auth::login($user);
            }
        );

        return $status == \Illuminate\Support\Facades\Password::PASSWORD_RESET
                    ? redirect()->route('dashboard')->with('status', __($status))
                    : back()->withErrors(['email' => [__($status)]]);
    }
}
