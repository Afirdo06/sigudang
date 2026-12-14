<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    private function admin(): User
    {
        return User::where('role', 'admin')->firstOrFail();
    }

    public function test_hanya_admin_bisa_membuka_halaman_pengguna(): void
    {
        $this->actingAs($this->admin())->get('/pengguna')->assertOk();
        $this->actingAs($this->admin())->get('/pengguna/terhapus')->assertOk();

        foreach (['staf', 'manajer'] as $role) {
            $this->actingAs(User::where('role', $role)->firstOrFail())
                ->get('/pengguna')
                ->assertForbidden();
        }
    }

    public function test_non_admin_tidak_bisa_mengubah_pengguna(): void
    {
        $admin = $this->admin();
        $staf = User::where('role', 'staf')->firstOrFail();

        foreach (['staf', 'manajer'] as $role) {
            $actor = User::where('role', $role)->firstOrFail();

            $this->actingAs($actor)->put("/pengguna/{$admin->id}", [
                'name' => 'Diretas',
                'email' => 'diretas@uji.test',
                'role' => 'admin',
            ])->assertForbidden();
            $this->actingAs($actor)->post("/pengguna/{$staf->id}/status")->assertForbidden();
            $this->actingAs($actor)->post("/pengguna/{$staf->id}/password", [
                'password' => 'passwordbaru',
                'password_confirmation' => 'passwordbaru',
            ])->assertForbidden();
            $this->actingAs($actor)->delete("/pengguna/{$staf->id}")->assertForbidden();
            $this->actingAs($actor)->post("/pengguna/{$staf->id}/pulihkan")->assertForbidden();
        }

        $this->assertSame('admin', $admin->fresh()->role);
        $this->assertTrue($staf->fresh()->is_active);
        $this->assertNotSoftDeleted('users', ['id' => $staf->id]);
    }

    public function test_admin_bisa_mencari_dan_memfilter_pengguna(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->get('/pengguna?role=staf')
            ->assertSee('staf@gudang.test')
            ->assertDontSee('manajer@gudang.test');

        $this->actingAs($admin)->get('/pengguna?q=manajer')
            ->assertSee('manajer@gudang.test')
            ->assertDontSee('staf@gudang.test');
    }

    public function test_admin_bisa_mengubah_data_dan_role_pengguna_lain(): void
    {
        $admin = $this->admin();
        $staf = User::where('role', 'staf')->firstOrFail();

        $this->actingAs($admin)->put("/pengguna/{$staf->id}", [
            'name' => 'Staf Baru',
            'email' => 'stafbaru@gudang.test',
            'role' => 'manajer',
            'department' => 'Logistic',
            'title' => 'Operator',
        ])->assertRedirect('/pengguna');

        $staf->refresh();
        $this->assertSame('Staf Baru', $staf->name);
        $this->assertSame('stafbaru@gudang.test', $staf->email);
        $this->assertSame('manajer', $staf->role);
        $this->assertSame('Logistic', $staf->department);
        $this->assertSame('Operator', $staf->title);
        $this->assertDatabaseHas('activity_logs', ['action' => 'ubah-pengguna']);
    }

    public function test_admin_tidak_bisa_mengubah_role_sendiri(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->put("/pengguna/{$admin->id}", [
            'name' => $admin->name,
            'email' => $admin->email,
            'role' => 'staf',
        ])->assertSessionHasErrors('role');

        $this->assertSame('admin', $admin->fresh()->role);
    }

    public function test_admin_bisa_mengaktifkan_dan_menonaktifkan_pengguna(): void
    {
        $admin = $this->admin();
        $staf = User::where('role', 'staf')->firstOrFail();

        $this->actingAs($admin)->post("/pengguna/{$staf->id}/status")->assertRedirect();
        $this->assertFalse($staf->fresh()->is_active);

        $this->actingAs($admin)->post("/pengguna/{$staf->id}/status")->assertRedirect();
        $this->assertTrue($staf->fresh()->is_active);
    }

    public function test_admin_tidak_bisa_menonaktifkan_akun_sendiri(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post("/pengguna/{$admin->id}/status")->assertSessionHasErrors('user');
        $this->assertTrue($admin->fresh()->is_active);
    }

    public function test_admin_bisa_reset_password_dengan_minimal_delapan_karakter(): void
    {
        $admin = $this->admin();
        $staf = User::where('role', 'staf')->firstOrFail();

        $this->actingAs($admin)->post("/pengguna/{$staf->id}/password", [
            'password' => 'pendek',
            'password_confirmation' => 'pendek',
        ])->assertSessionHasErrors('password');

        $this->actingAs($admin)->post("/pengguna/{$staf->id}/password", [
            'password' => 'passwordbaru',
            'password_confirmation' => 'passwordbaru',
        ])->assertSessionHasNoErrors();

        $this->assertTrue(password_verify('passwordbaru', $staf->fresh()->password));
    }

    public function test_pengguna_terhapus_tidak_terlihat_tidak_bisa_login_dan_bisa_dipulihkan(): void
    {
        $admin = $this->admin();
        $staf = User::where('role', 'staf')->firstOrFail();

        $this->actingAs($admin)->delete("/pengguna/{$staf->id}")->assertRedirect('/pengguna');

        $this->assertSoftDeleted('users', ['id' => $staf->id]);
        $this->actingAs($admin)->get('/pengguna')->assertDontSee($staf->email);
        $this->actingAs($admin)->get('/pengguna/terhapus')->assertSee($staf->email);

        $this->post('/logout');
        $this->post('/login', ['email' => $staf->email, 'password' => 'password123'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->actingAs($admin)->post("/pengguna/{$staf->id}/pulihkan")->assertRedirect();
        $this->assertNotSoftDeleted('users', ['id' => $staf->id]);
        $this->actingAs($admin)->get('/pengguna')->assertSee($staf->email);
    }

    public function test_admin_tidak_bisa_menghapus_akun_sendiri(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->delete("/pengguna/{$admin->id}")->assertSessionHasErrors('user');
        $this->assertNotSoftDeleted('users', ['id' => $admin->id]);
    }
}
