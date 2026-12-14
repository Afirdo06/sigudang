<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnsureRole
{
    public function handle(Request $request, Closure $next, string ...$roles)
    {
        $user = $request->user();

        // Akun yang dinonaktifkan langsung keluar walau sesinya masih ada
        if (! $user->is_active) {
            Auth::logout();
            $request->session()->invalidate();

            return redirect()->route('login');
        }

        abort_if($roles && ! $user->hasRole(...$roles), 403, 'Anda tidak punya akses ke halaman ini.');

        return $next($request);
    }
}
