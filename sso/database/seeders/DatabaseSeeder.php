<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Data awal untuk demo: akun contoh dan aplikasi Gudang (lihat LokalSeeder).
     * Tidak berisi data karyawan atau aplikasi perusahaan yang sebenarnya.
     */
    public function run(): void
    {
        $this->call(LokalSeeder::class);
    }
}
