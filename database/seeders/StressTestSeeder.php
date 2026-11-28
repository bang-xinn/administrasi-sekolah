<?php

namespace Database\Seeders;

use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\SiswaKelas;
use App\Models\TahunAjaran;
use App\Models\Wali;
use Illuminate\Database\Seeder;
use RuntimeException;

class StressTestSeeder extends Seeder
{
    /**
     * Inject bulk dummy data for UI, pagination, and query load testing.
     *
     * Requires a seeded database: at least one active academic year and classes.
     */
    public function run(): void
    {
        $tahunAjaran = TahunAjaran::aktif()->first();

        if (! $tahunAjaran) {
            throw new RuntimeException(
                'Tidak ada tahun ajaran aktif. Aktifkan satu tahun ajaran sebelum menjalankan StressTestSeeder.'
            );
        }

        $kelasList = Kelas::all();

        if ($kelasList->isEmpty()) {
            throw new RuntimeException(
                'Belum ada data kelas. Jalankan DatabaseSeeder terlebih dahulu sebelum menjalankan StressTestSeeder.'
            );
        }

        $waliList = Wali::factory()->count(500)->create();

        $siswaList = Siswa::factory()
            ->count(1000)
            ->state(fn () => ['wali_id' => $waliList->random()->id])
            ->create();

        $now = now();
        $enrollments = [];

        foreach ($siswaList as $siswa) {
            $enrollments[] = [
                'siswa_id' => $siswa->id,
                'kelas_id' => $kelasList->random()->id,
                'tahun_ajaran_id' => $tahunAjaran->id,
                'status' => 'aktif',
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        // Chunked inserts keep the SQLite bind-variable count under its limit.
        foreach (array_chunk($enrollments, 500) as $chunk) {
            SiswaKelas::insert($chunk);
        }
    }
}
