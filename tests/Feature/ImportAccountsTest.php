<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ImportAccountsTest extends TestCase
{
    use RefreshDatabase;

    /** Dump tiruan, tanpa data asli. */
    private function dump(): string
    {
        $hash = password_hash('rahasia-uji', PASSWORD_BCRYPT, ['cost' => 4]);
        $file = tempnam(sys_get_temp_dir(), 'dump');
        file_put_contents($file, <<<SQL
        CREATE TABLE `users` (
          `id` bigint(20) NOT NULL,
          `name` varchar(255) NOT NULL,
          `email` varchar(255) NOT NULL,
          `password` varchar(255) NOT NULL,
          `department` varchar(255) DEFAULT NULL,
          `is_super_admin` tinyint(1) NOT NULL,
          `title` varchar(255) DEFAULT NULL
        ) ENGINE=InnoDB;
        INSERT INTO `users` VALUES
        (1,'Budi O\'Gudang; (A)','budi@uji.test','{$hash}','Logistic',0,'Operator Logistik'),
        (2,'Sari','sari@uji.test','{$hash}','Finance',0,NULL),
        (3,'Tono','tono@uji.test','{$hash}','IT',1,'Super Admin');
        SQL);

        return $file;
    }

    public function test_hanya_akun_gudang_yang_diimpor(): void
    {
        $this->artisan('gudang:impor-akun', ['file' => $this->dump()])->assertSuccessful();

        $this->assertSame(1, User::count());
        $this->assertSame('staf', User::where('email', 'budi@uji.test')->value('role'));
        $this->assertSame("Budi O'Gudang; (A)", User::where('email', 'budi@uji.test')->value('name'));
        $this->assertNull(User::where('email', 'tono@uji.test')->first());

        $this->post('/login', ['email' => 'budi@uji.test', 'password' => 'rahasia-uji'])->assertRedirect('/');
        $this->assertAuthenticated();
    }

    public function test_impor_ulang_tidak_menimpa_role_dari_admin(): void
    {
        $file = $this->dump();
        $this->artisan('gudang:impor-akun', ['file' => $file]);
        User::where('email', 'budi@uji.test')->update(['role' => 'manajer']);
        $this->artisan('gudang:impor-akun', ['file' => $file])->assertSuccessful();

        $this->assertSame('manajer', User::where('email', 'budi@uji.test')->value('role'));
    }

    public function test_role_dari_admin_tidak_dinonaktifkan_saat_impor_ulang(): void
    {
        $file = $this->dump();
        $this->artisan('gudang:impor-akun', ['file' => $file]);

        $manajer = User::create([
            'name' => 'Manajer Gudang',
            'email' => 'manajer@uji.test',
            'password' => 'rahasia-uji',
            'role' => 'manajer',
            'is_active' => true,
            'department' => 'Logistic',
        ]);
        $stafLama = User::create([
            'name' => 'Staf Lama',
            'email' => 'lama@uji.test',
            'password' => 'rahasia-uji',
            'role' => 'staf',
            'is_active' => true,
            'department' => 'Logistic',
        ]);

        $this->artisan('gudang:impor-akun', ['file' => $file])->assertSuccessful();

        $this->assertTrue($manajer->fresh()->is_active);
        $this->assertFalse($stafLama->fresh()->is_active);
    }

    public function test_akun_tidak_bisa_dibuat_dari_aplikasi(): void
    {
        $this->post('/pengguna', ['email' => 'x@uji.test'])->assertStatus(405);
        $this->get('/register')->assertNotFound();
    }
}
