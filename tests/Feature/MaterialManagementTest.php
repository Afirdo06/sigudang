<?php

namespace Tests\Feature;

use App\Models\Material;
use App\Models\StockTransaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MaterialManagementTest extends TestCase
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

    public function test_hanya_admin_bisa_mengelola_bahan(): void
    {
        $this->actingAs($this->admin())->get('/bahan')->assertOk();
        $this->actingAs($this->admin())->get('/bahan/baru')->assertOk();
        $this->actingAs($this->admin())->get('/bahan/terhapus')->assertOk();

        foreach (['staf', 'manajer'] as $role) {
            $this->actingAs(User::where('role', $role)->firstOrFail())
                ->get('/bahan')
                ->assertForbidden();
        }
    }

    public function test_non_admin_tidak_bisa_mengubah_bahan(): void
    {
        $material = Material::firstOrFail();

        foreach (['staf', 'manajer'] as $role) {
            $actor = User::where('role', $role)->firstOrFail();

            $this->actingAs($actor)->get('/bahan/baru')->assertForbidden();
            $this->actingAs($actor)->post('/bahan', [
                'code' => 'BHN-999',
                'name' => 'Palsu',
                'unit' => 'kg',
                'min_stock' => 1,
            ])->assertForbidden();
            $this->actingAs($actor)->put("/bahan/{$material->id}", [
                'code' => $material->code,
                'name' => 'Diubah',
                'unit' => 'kg',
                'min_stock' => 1,
            ])->assertForbidden();
            $this->actingAs($actor)->delete("/bahan/{$material->id}")->assertForbidden();
            $this->actingAs($actor)->post("/bahan/{$material->id}/pulihkan")->assertForbidden();
        }

        $this->assertDatabaseMissing('materials', ['code' => 'BHN-999']);
        $this->assertNotSoftDeleted('materials', ['id' => $material->id]);
    }

    public function test_admin_bisa_menambah_bahan(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post('/bahan', [
            'code' => 'BHN-004',
            'name' => 'Glukosa',
            'unit' => 'kg',
            'min_stock' => 25,
        ])->assertRedirect('/bahan');

        $this->assertDatabaseHas('materials', [
            'code' => 'BHN-004',
            'name' => 'Glukosa',
            'unit' => 'kg',
            'min_stock' => 25,
        ]);
        $this->assertDatabaseHas('activity_logs', ['action' => 'tambah-bahan']);
    }

    public function test_validasi_bahan(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post('/bahan', [
            'code' => 'BHN-001',
            'name' => '',
            'unit' => '',
            'min_stock' => -1,
        ])->assertSessionHasErrors(['code', 'name', 'unit', 'min_stock']);
    }

    public function test_admin_bisa_mengubah_bahan(): void
    {
        $admin = $this->admin();
        $material = Material::firstOrFail();

        $this->actingAs($admin)->put("/bahan/{$material->id}", [
            'code' => $material->code,
            'name' => 'Nama Baru',
            'unit' => 'gram',
            'min_stock' => 12,
        ])->assertRedirect('/bahan');

        $material->refresh();
        $this->assertSame('Nama Baru', $material->name);
        $this->assertSame('gram', $material->unit);
        $this->assertEquals(12, $material->min_stock);
    }

    public function test_bahan_terhapus_tidak_terlihat_dan_bisa_dipulihkan(): void
    {
        $admin = $this->admin();
        $material = Material::firstOrFail();
        $staf = User::where('role', 'staf')->firstOrFail();

        $transaction = StockTransaction::create([
            'material_id' => $material->id,
            'user_id' => $staf->id,
            'type' => 'masuk',
            'plant' => 'Cikarang',
            'quantity' => 5,
            'date' => now()->toDateString(),
            'party' => 'Supplier',
        ]);

        $this->actingAs($admin)->delete("/bahan/{$material->id}")->assertRedirect('/bahan');

        $this->assertSoftDeleted('materials', ['id' => $material->id]);
        $this->actingAs($admin)->get('/bahan')->assertDontSee($material->name);
        // Nama bahan boleh tetap muncul di Aktivitas Terbaru, tapi tidak di daftar stok.
        $this->actingAs($admin)->get('/')->assertViewHas('stocks', fn ($stocks) => $stocks->doesntContain(fn ($row) => $row['material']->id === $material->id));
        $this->actingAs($admin)->get('/transaksi')->assertSee($material->name);
        $this->assertSame($material->name, $transaction->fresh()->material->name);
        $this->actingAs($admin)->get('/bahan/terhapus')->assertSee($material->name);

        $this->actingAs($admin)->post("/bahan/{$material->id}/pulihkan")->assertRedirect();
        $this->assertNotSoftDeleted('materials', ['id' => $material->id]);
        $this->actingAs($admin)->get('/bahan')->assertSee($material->name);
    }
}
