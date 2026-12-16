<?php

namespace Database\Seeders;

use App\Models\Application;
use App\Models\User;
use Illuminate\Database\Seeder;

/** Akun DUMMY, emailnya sama dengan akun percobaan di Gudang. */
class LokalSeeder extends Seeder
{
    public function run(): void
    {
        $gudang = Application::updateOrCreate(['name' => 'Gudang'], [
            'description' => 'Sistem bahan masuk dan keluar',
            'icon' => "\u{1F4E6}",
            'callback_url' => 'http://127.0.0.1:8000/sso-login',
            'is_public' => false,
        ]);

        foreach (['admin' => 'Admin Gudang', 'manajer' => 'Manajer Gudang', 'staf' => 'Staf Gudang'] as $key => $name) {
            $user = User::firstOrNew(['email' => "{$key}@gudang.test"]);
            $user->fill(['name' => $name, 'password' => 'password123', 'department' => 'Logistic']);
            $user->is_super_admin = $key === 'admin';
            $user->save();
            $user->applications()->syncWithoutDetaching([$gudang->id]);
        }
    }
}