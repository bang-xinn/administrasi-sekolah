<?php

namespace Database\Seeders;

use App\Models\Kelas;
use Illuminate\Database\Seeder;

class KelasSeeder extends Seeder
{
    /**
     * Seed three rombel (parallel classes) for every tingkat.
     *
     * SD: Kelas 1A-1C ... Kelas 6A-6C. TK: TK A1-A3 and TK B1-B3.
     */
    public function run(): void
    {
        $rombel = [];

        foreach (range(1, 6) as $tingkat) {
            foreach (['A', 'B', 'C'] as $paralel) {
                $rombel[] = ['nama' => "Kelas {$tingkat}{$paralel}", 'jenjang' => 'SD'];
            }
        }

        foreach (['A', 'B'] as $kelompok) {
            foreach (range(1, 3) as $paralel) {
                $rombel[] = ['nama' => "TK {$kelompok}{$paralel}", 'jenjang' => 'TK'];
            }
        }

        foreach ($rombel as $kelas) {
            Kelas::firstOrCreate($kelas);
        }
    }
}
