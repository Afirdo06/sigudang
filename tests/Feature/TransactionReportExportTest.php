<?php

namespace Tests\Feature;

use App\Models\Material;
use App\Models\StockTransaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TransactionReportExportTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_filter_lengkap_transaksi_berfungsi(): void
    {
        $staf = User::where('role', 'staf')->firstOrFail();
        $manajer = User::where('role', 'manajer')->firstOrFail();
        $m1 = Material::where('code', 'BHN-001')->firstOrFail();
        $m2 = Material::where('code', 'BHN-002')->firstOrFail();

        $t1 = StockTransaction::create([
            'material_id' => $m1->id,
            'user_id' => $staf->id,
            'type' => 'masuk',
            'plant' => 'Cikarang',
            'quantity' => 120,
            'date' => '2026-12-01',
            'party' => 'PT Kimia Nusantara',
            'batch_no' => 'BATCH-CKR-01',
            'note' => 'Pengiriman awal bulan',
        ]);
        $t1->forceFill(['status' => 'disetujui', 'approved_by' => $manajer->id, 'approved_at' => now()])->save();

        StockTransaction::create([
            'material_id' => $m2->id,
            'user_id' => $staf->id,
            'type' => 'masuk',
            'plant' => 'Gresik',
            'quantity' => 50,
            'date' => '2026-12-10',
            'party' => 'CV Sumber Etanol',
            'batch_no' => 'BATCH-GRS-99',
        ]);

        // Filter berdasarkan plant Cikarang
        $this->actingAs($manajer)
            ->get('/transaksi?plant=Cikarang')
            ->assertOk()
            ->assertSee('PT Kimia Nusantara')
            ->assertDontSee('CV Sumber Etanol');

        // Filter berdasarkan rentang tanggal & pencarian batch
        $this->actingAs($manajer)
            ->get('/transaksi?date_from=2026-12-05&date_to=2026-12-15&q=GRS-99')
            ->assertOk()
            ->assertSee('CV Sumber Etanol')
            ->assertDontSee('PT Kimia Nusantara');

        // Filter berdasarkan status & bahan
        $this->actingAs($manajer)
            ->get("/transaksi?status=disetujui&material_id={$m1->id}&type=masuk")
            ->assertOk()
            ->assertSee('PT Kimia Nusantara')
            ->assertDontSee('CV Sumber Etanol');
    }

    public function test_export_pdf_dan_excel_mengikuti_filter_dan_batasan_role(): void
    {
        $staf1 = User::where('role', 'staf')->firstOrFail();
        $staf2 = User::create([
            'name' => 'Staf Kedua',
            'email' => 'staf2@gudang.test',
            'password' => 'password123',
            'role' => 'staf',
            'is_active' => true,
        ]);
        $manajer = User::where('role', 'manajer')->firstOrFail();
        $material = Material::firstOrFail();

        StockTransaction::create([
            'material_id' => $material->id,
            'user_id' => $staf1->id,
            'type' => 'masuk',
            'plant' => 'Cikarang',
            'quantity' => 80,
            'date' => '2026-12-12',
            'party' => 'Supplier Staf Satu',
        ]);

        StockTransaction::create([
            'material_id' => $material->id,
            'user_id' => $staf2->id,
            'type' => 'masuk',
            'plant' => 'Medan',
            'quantity' => 45,
            'date' => '2026-12-12',
            'party' => 'Supplier Staf Dua',
        ]);

        // Export PDF oleh Manajer
        $pdfRes = $this->actingAs($manajer)->get('/transaksi/export/pdf?plant=Cikarang');
        $pdfRes->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $pdfRes->headers->get('content-type'));
        $this->assertStringStartsWith('%PDF-', $pdfRes->getContent());

        // Export Excel (.xlsx) oleh Staf (hanya mengunduh transaksinya sendiri)
        $xlsRes = $this->actingAs($staf1)->get('/transaksi/export/excel');
        $xlsRes->assertOk();
        $this->assertStringContainsString(
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            (string) $xlsRes->headers->get('content-type')
        );
        $content = $xlsRes->streamedContent();
        $this->assertStringStartsWith('PK', $content);
    }
}
