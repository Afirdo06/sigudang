<?php

namespace Tests\Feature;

use App\Models\Material;
use App\Models\StockTransaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GudangTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    private function user(string $role): User
    {
        return User::where('role', $role)->firstOrFail();
    }

    private function input(string $type, float $qty): void
    {
        $this->actingAs($this->user('staf'))->post('/transaksi', [
            'type' => $type,
            'material_id' => Material::first()->id,
            'plant' => 'Cikarang',
            'quantity' => $qty,
            'date' => now()->toDateString(),
            'party' => 'Uji',
        ]);
    }

    private function approve(StockTransaction $t)
    {
        return $this->actingAs($this->user('manajer'))->post("/transaksi/{$t->id}/setujui");
    }

    public function test_admin_tidak_bisa_input_atau_menyetujui_transaksi(): void
    {
        $admin = $this->user('admin');

        $this->actingAs($admin)->get('/transaksi/masuk/baru')->assertForbidden();
        $this->actingAs($admin)->post('/transaksi', [
            'type' => 'masuk',
            'material_id' => Material::first()->id,
            'plant' => 'Cikarang',
            'quantity' => 10,
            'date' => now()->toDateString(),
            'party' => 'Uji',
        ])->assertForbidden();

        $this->input('masuk', 10);
        $t = StockTransaction::firstOrFail();

        $this->actingAs($admin)->post("/transaksi/{$t->id}/setujui")->assertForbidden();
        $this->actingAs($admin)->post("/transaksi/{$t->id}/tolak", ['reject_reason' => 'x'])->assertForbidden();
        $this->assertSame('menunggu', $t->fresh()->status);
    }

    public function test_tamu_diarahkan_ke_login(): void
    {
        $this->get('/')->assertRedirect('/login');
    }

    public function test_login_dan_akun_nonaktif(): void
    {
        $data = ['email' => 'staf@gudang.test', 'password' => 'password123'];
        $this->post('/login', $data)->assertRedirect('/');
        $this->assertAuthenticated();

        $this->post('/logout');
        $this->user('staf')->update(['is_active' => false]);
        $this->post('/login', $data)->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_setiap_role_bisa_membuka_halamannya(): void
    {
        $pages = [
            'staf' => ['/', '/transaksi', '/transaksi/masuk/baru', '/transaksi/keluar/baru'],
            'manajer' => ['/', '/transaksi', '/log'],
            'admin' => ['/', '/transaksi', '/log'],
        ];

        foreach ($pages as $role => $urls) {
            foreach ($urls as $url) {
                $this->actingAs($this->user($role))->get($url)->assertOk();
            }
        }
    }

    public function test_akses_dibatasi_per_role(): void
    {
        $this->actingAs($this->user('staf'))->get('/pengguna')->assertForbidden();
        $this->actingAs($this->user('staf'))->get('/log')->assertForbidden();
        $this->actingAs($this->user('manajer'))->get('/bahan')->assertForbidden();

        $this->input('masuk', 10);
        $id = StockTransaction::first()->id;
        $this->actingAs($this->user('staf'))->post("/transaksi/{$id}/setujui")->assertForbidden();
    }

    public function test_stok_berubah_setelah_disetujui(): void
    {
        $this->input('masuk', 100);
        $this->assertSame(0.0, Material::first()->stock('Cikarang'));

        $this->approve(StockTransaction::first())->assertSessionHasNoErrors();
        $this->assertSame(100.0, Material::first()->stock('Cikarang'));
        $this->assertSame(0.0, Material::first()->stock('Gresik'));
    }

    public function test_stok_tidak_bisa_minus(): void
    {
        $this->input('keluar', 1);
        $this->assertSame(0, StockTransaction::count());

        $this->input('masuk', 100);
        $this->approve(StockTransaction::first());

        // Dua pengajuan keluar yang masing-masing cukup, tetapi totalnya melebihi stok
        $this->input('keluar', 70);
        $this->input('keluar', 70);
        [$a, $b] = StockTransaction::where('type', 'keluar')->get()->all();

        $this->approve($a)->assertSessionHasNoErrors();
        $this->approve($b)->assertSessionHasErrors('quantity');
        $this->assertSame(30.0, Material::first()->stock('Cikarang'));
        $this->assertSame('menunggu', $b->fresh()->status);
    }

    public function test_transaksi_tidak_bisa_diproses_dua_kali(): void
    {
        $this->input('masuk', 50);
        $t = StockTransaction::first();
        $this->approve($t);
        $this->actingAs($this->user('manajer'))
            ->post("/transaksi/{$t->id}/tolak", ['reject_reason' => 'salah'])
            ->assertSessionHasErrors('status');
        $this->assertSame('disetujui', $t->fresh()->status);
    }
}
