<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreNaikKelasRequest;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\SiswaKelas;
use App\Models\TahunAjaran;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class NaikKelasController extends Controller
{
    /**
     * Show the promotion screen for one class of origin.
     */
    public function index(Request $request): View
    {
        $taAktif = TahunAjaran::aktif()->first();

        $jenjang = in_array($request->input('jenjang'), ['TK', 'SD'], true)
            ? $request->input('jenjang')
            : null;

        $kelasList = Kelas::query()
            ->when($jenjang, fn ($query) => $query->jenjang($jenjang))
            ->orderBy('jenjang', 'asc')
            ->orderBy('nama', 'asc')
            ->get();

        $kelasAsal = $kelasList->firstWhere('id', (int) $request->input('kelas_asal_id'));

        // The origin class is read through the enrollment history, not only
        // through the active year: right after the year rolls over the previous
        // placement is the only record left. Students already placed in the
        // active year are dropped, so the list empties as they get promoted.
        $siswaList = collect();
        if ($kelasAsal && $taAktif) {
            $siswaList = Siswa::query()
                ->whereHas('siswaKelas', function ($query) use ($kelasAsal) {
                    $query->where('kelas_id', $kelasAsal->id);
                })
                ->whereDoesntHave('siswaKelas', function ($query) use ($taAktif) {
                    $query->where('tahun_ajaran_id', $taAktif->id);
                })
                ->orderBy('nama', 'asc')
                ->get();
        }

        // Target classes stay inside the jenjang. The class of origin is kept in
        // the list so a student can repeat the same level (tinggal kelas).
        $kelasTujuanList = $kelasList->values();

        if ($kelasAsal) {
            if ($jenjang === 'SD') {
                if (preg_match('/(\d+)/', $kelasAsal->nama, $m)) {
                    $angkaAsal = (int) $m[1];
                    $kelasTujuanList = $kelasTujuanList
                        ->filter(function (Kelas $kelas) use ($angkaAsal) {
                            if (preg_match('/(\d+)/', $kelas->nama, $mm)) {
                                // Repeat the same level (tinggal kelas) or move up
                                // exactly one level, never skip ahead.
                                return (int) $mm[1] >= $angkaAsal && (int) $mm[1] <= $angkaAsal + 1;
                            }

                            return true;
                        })
                        ->values();
                }
            } elseif ($jenjang === 'TK') {
                $namaAsalLower = strtolower($kelasAsal->nama);
                if (str_contains($namaAsalLower, 'a')) {
                    // Repeat TK A or move up to TK B.
                    $kelasTujuanList = $kelasTujuanList
                        ->filter(function (Kelas $kelas) {
                            $nama = strtolower($kelas->nama);

                            return str_contains($nama, 'a') || str_contains($nama, 'b');
                        })
                        ->values();
                } elseif (str_contains($namaAsalLower, 'b')) {
                    // No level above TK B here, so TK B can only repeat itself.
                    $kelasTujuanList = $kelasTujuanList
                        ->filter(function (Kelas $kelas) {
                            return str_contains(strtolower($kelas->nama), 'b');
                        })
                        ->values();
                }
            }
        }

        return view('naik_kelas.index', [
            'taAktif' => $taAktif,
            'jenjang' => $jenjang,
            'kelasList' => $kelasList,
            'kelasTujuanList' => $kelasTujuanList,
            'kelasAsal' => $kelasAsal,
            'siswaList' => $siswaList,
        ]);
    }

    /**
     * Place every selected student in the target class for the active year.
     */
    public function store(StoreNaikKelasRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $taAktif = TahunAjaran::aktif()->first();

        if (! $taAktif) {
            return redirect()->route('naik-kelas.index')
                ->with('error', 'Tahun ajaran aktif belum diatur, proses naik kelas tidak dapat dijalankan.');
        }

        DB::transaction(function () use ($validated, $taAktif) {
            // One enrollment per student and active year. Re-running the process
            // for the same student updates that row instead of stacking a second
            // active class on top of it.
            foreach ($validated['siswa_id'] as $siswaId) {
                SiswaKelas::updateOrCreate(
                    [
                        'siswa_id' => $siswaId,
                        'tahun_ajaran_id' => $taAktif->id,
                    ],
                    [
                        'kelas_id' => $validated['kelas_tujuan_id'],
                        'status' => 'aktif',
                    ]
                );
            }
        });

        return redirect()->route('naik-kelas.index')
            ->with('success', 'Siswa berhasil dinaikkan / dipindah ke kelas baru!');
    }
}
