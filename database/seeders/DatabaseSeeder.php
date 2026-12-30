<?php

namespace Database\Seeders;

use App\Models\PeriodeMagang;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrNew(['email' => 'admin@simmagang.test']);

        // Password admin hanya diisi saat akun baru dibuat.
        if (! $admin->exists) {
            $admin->forceFill(['name' => 'Admin BPS', 'password' => 'admin12345', 'role' => 'admin'])->save();
        }

        // Ganti password pembimbing di sini, lalu jalankan lagi: php artisan db:seed
        User::firstOrNew(['email' => 'pembimbing@simmagang.test'])->forceFill([
            'name' => 'Pembimbing',
            'password' => 'pembimbing12345',
            'role' => 'pembimbing',
        ])->save();

        PeriodeMagang::firstOrCreate(['nama' => 'Aturan Magang'], ['buka_logbook' => '07:00']);
    }
}