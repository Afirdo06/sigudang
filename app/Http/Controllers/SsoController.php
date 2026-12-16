<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Encryption\Encrypter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class SsoController extends Controller
{
    public function __invoke(Request $request)
    {
        $key = (string) config('gudang.sso_key');
        abort_if($key === '', 404);

        $token = $request->query('token');

        if (! is_string($token)) {
            return $this->fail('Token SSO tidak ada.');
        }

        try {
            $encrypter = new Encrypter(base64_decode(str_replace('base64:', '', $key)), 'AES-256-CBC');
            $payload = json_decode($encrypter->decryptString($token), true);
        } catch (DecryptException) {
            return $this->fail('Token SSO tidak sah.');
        }

        if (! isset($payload['email'], $payload['expires_at']) || $payload['expires_at'] < now()->timestamp) {
            return $this->fail('Token SSO sudah kedaluwarsa. Buka lagi dari SSO.');
        }

        // Sekali pakai: token yang sama tidak bisa dipakai ulang
        if (! Cache::add('sso:'.hash('sha256', $token), true, now()->addMinutes(5))) {
            return $this->fail('Token SSO sudah pernah dipakai.');
        }

        // Role dari token diabaikan, role diatur di Gudang
        $user = User::where('email', $payload['email'])->where('is_active', true)->first();

        if (! $user) {
            return $this->fail('Akun Anda belum terdaftar atau nonaktif di Gudang.');
        }

        Auth::login($user);
        $request->session()->regenerate();
        ActivityLog::record('login', 'Masuk lewat SSO');

        return redirect()->route('dashboard');
    }

    private function fail(string $message)
    {
        Auth::logout();

        return redirect()->route('login')->withErrors(['sso' => $message]);
    }
}
