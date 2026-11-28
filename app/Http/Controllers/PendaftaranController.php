<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePendaftaranRequest;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\SiswaKelas;
use App\Models\TahunAjaran;
use App\Models\Wali;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PendaftaranController extends Controller
{
    /**
     * Show the new-student registration form.
     */
    public function create(Request $request): View
    {
        // The sidebar passes the jenjang so the dropdown can start pre-selected.
        $jenjangAwal = $request->query('jenjang');
        if (! in_array($jenjangAwal, ['TK', 'SD'], true)) {
            $jenjangAwal = null;
        }

        return view('pendaftaran.create', [
            'kelasList' => Kelas::orderBy('jenjang', 'asc')->orderBy('nama', 'asc')->get(),
            'waliList' => Wali::orderBy('nama', 'asc')->get(),
            'taAktif' => TahunAjaran::aktif()->first(),
            'jenjangAwal' => $jenjangAwal,
        ]);
    }

    /**
     * Store a newly registered student and enroll them in the selected class.
     */
    public function store(StorePendaftaranRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        DB::transaction(function () use ($validated) {
            $siswa = Siswa::create([
                'nis' => $validated['nis'],
                'nisn' => $validated['nisn'] ?? null,
                'nama' => $validated['nama'],
                'jenis_kelamin' => $validated['jenis_kelamin'],
                'tempat_lahir' => $validated['tempat_lahir'] ?? null,
                'tgl_lahir' => $validated['tgl_lahir'] ?? null,
                'agama' => $validated['agama'] ?? null,
                'alamat' => $validated['alamat'] ?? null,
                'tgl_masuk' => now()->toDateString(),
                'wali_id' => $validated['wali_id'] ?? null,
                'jenjang' => $validated['jenjang'],
                'status' => 'aktif',
            ]);

            $taAktif = TahunAjaran::aktif()->first();

            if ($taAktif) {
                SiswaKelas::create([
                    'siswa_id' => $siswa->id,
                    'kelas_id' => $validated['kelas_id'],
                    'tahun_ajaran_id' => $taAktif->id,
                    'status' => 'baru',
                ]);
            }
        });

        return redirect()->route('siswa.index')->with('success', 'Pendaftaran siswa berhasil disimpan.');
    }
}
