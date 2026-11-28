<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $taAktif = TahunAjaran::aktif()->first();
        $taId = $taAktif?->id;

        $countSiswaTk = Siswa::aktif()->jenjang('TK')->count();
        $countSiswaSd = Siswa::aktif()->jenjang('SD')->count();
        $totalSiswaAktif = $countSiswaTk + $countSiswaSd;
        $countKelas = Kelas::count();

        $siswaPerKelas = Kelas::orderBy('jenjang', 'asc')
            ->orderBy('nama', 'asc')
            ->withCount(['siswaKelas as jumlah_siswa' => function ($query) use ($taId) {
                if ($taId) {
                    $query->where('tahun_ajaran_id', $taId);
                }
            }])
            ->get();

        $maxSiswa = $siswaPerKelas->max('jumlah_siswa') ?: 0;
        $totalSiswaDiKelas = $siswaPerKelas->sum('jumlah_siswa');

        return view('dashboard', [
            'taAktif' => $taAktif,
            'countSiswaTk' => $countSiswaTk,
            'countSiswaSd' => $countSiswaSd,
            'totalSiswaAktif' => $totalSiswaAktif,
            'countKelas' => $countKelas,
            'siswaPerKelas' => $siswaPerKelas,
            'maxSiswa' => $maxSiswa,
            'totalSiswaDiKelas' => $totalSiswaDiKelas,
        ]);
    }
}
