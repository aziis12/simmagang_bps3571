<?php

namespace Database\Seeders;

use App\Models\PeriodeMagang;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrNew(['email' => 'admin@simmagang.test'])->forceFill([
            'name' => 'Admin BPS',
            'password' => 'admin12345',
            'role' => 'admin',
        ])->save();

        PeriodeMagang::firstOrCreate(['nama' => 'Aturan Magang'], ['buka_logbook' => '07:00']);

    }
}