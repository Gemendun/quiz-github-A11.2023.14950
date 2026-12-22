<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@poliklinik.test'],
            ['nama' => 'Admin Poliklinik', 'role' => 'admin', 'password' => Hash::make('password')]
        );
        User::updateOrCreate(
            ['email' => 'dokter@poliklinik.test'],
            ['nama' => 'Dokter Poliklinik', 'role' => 'dokter', 'password' => Hash::make('password')]
        );
        User::updateOrCreate(
            ['email' => 'pasien@poliklinik.test'],
            ['nama' => 'Pasien Poliklinik', 'role' => 'pasien', 'password' => Hash::make('password')]
        );
    }
}
