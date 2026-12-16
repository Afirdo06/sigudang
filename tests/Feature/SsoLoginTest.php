<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Encryption\Encrypter;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SsoLoginTest extends TestCase
{
    use RefreshDatabase;

    private string $key;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        $this->key = random_bytes(32);
        config(['gudang.sso_key' => 'base64:'.base64_encode($this->key)]);
    }

    private function url(array $override = [], ?string $key = null): string
    {
        $token = (new Encrypter($key ?? $this->key, 'AES-256-CBC'))->encryptString(json_encode($override + [
            'email' => 'staf@gudang.test', 'role' => 'admin', 'expires_at' => now()->addMinute()->timestamp,
        ]));

        return '/sso-login?token='.urlencode($token);
    }

    public function test_token_sah_membuat_user_masuk_dan_hanya_sekali_pakai(): void
    {
        $url = $this->url();
        $this->get($url)->assertRedirect('/');
        $this->assertAuthenticatedAs(User::where('email', 'staf@gudang.test')->first());
        $this->assertSame('staf', auth()->user()->role);

        $this->get($url)->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_token_buruk_ditolak(): void
    {
        $urls = [
            $this->url(['expires_at' => now()->subSecond()->timestamp]),
            $this->url(key: random_bytes(32)),
            $this->url(['email' => 'orang.lain@uji.test']),
            '/sso-login?token=ngawur',
            '/sso-login',
        ];

        foreach ($urls as $url) {
            $this->get($url)->assertRedirect('/login')->assertSessionHasErrors('sso');
            $this->assertGuest();
        }
    }

    public function test_mode_hanya_sso_mematikan_login_password(): void
    {
        config(['gudang.sso_only' => true, 'gudang.sso_url' => 'http://sso.test']);

        // Buka Gudang tanpa login: langsung dibawa ke SSO perusahaan
        $this->get('/login')->assertRedirect('http://sso.test');
        $this->get('/')->assertRedirect('/login');

        // Jika SSO gagal, halaman login tampil dengan pesan (tidak berputar ke SSO)
        $this->get('/sso-login?token=ngawur')->assertRedirect('/login');
        $this->followingRedirects()->get('/sso-login?token=ngawur')
            ->assertOk()
            ->assertSee('Login lewat SSO')
            ->assertDontSee('name="password"', false);

        $this->post('/login', ['email' => 'staf@gudang.test', 'password' => 'password123'])
            ->assertRedirect('/login')->assertSessionHasErrors('sso');
        $this->assertGuest();

        $this->get($this->url())->assertRedirect('/');
        $this->assertAuthenticated();
    }

    public function test_mati_jika_kunci_kosong(): void
    {
        config(['gudang.sso_key' => null]);
        $this->get('/sso-login?token=x')->assertNotFound();
    }
}
