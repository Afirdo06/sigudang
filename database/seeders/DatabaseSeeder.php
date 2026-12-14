<?php

namespace Database\Seeders;

use App\Models\Material;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /** Akun dan data DUMMY untuk percobaan di laptop. Jangan dipakai di server. */
    public function run(): void
    {
        foreach (['admin' => 'Admin Sistem', 'manajer' => 'Manajer Gudang', 'staf' => 'Staf Gudang'] as $role => $name) {
            User::firstOrCreate(
                ['email' => "{$role}@gudang.test"],
                ['name' => $name, 'role' => $role, 'password' => 'password123'],
            );
        }

        foreach ([
            ['BHN-001', 'Asam Sitrat', 'kg', 500],
            ['BHN-002', 'Etanol 96%', 'liter', 200],
            ['BHN-003', 'Soda Api (NaOH)', 'kg', 300],
        ] as [$code, $name, $unit, $min]) {
            Material::firstOrCreate(['code' => $code], ['name' => $name, 'unit' => $unit, 'min_stock' => $min]);
        }
    }
}
