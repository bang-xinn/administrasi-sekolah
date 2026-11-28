<?php

namespace Database\Seeders;

use App\Models\TahunAjaran;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@sekolah.test'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'aktif' => true,
            ]
        );

        TahunAjaran::firstOrCreate(
            ['tahun' => '2026/2027'],
            ['aktif' => true]
        );

        $this->call(KelasSeeder::class);
    }
}
