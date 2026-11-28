<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSiswaRequest;
use App\Http\Requests\UpdateSiswaRequest;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\SiswaKelas;
use App\Models\TahunAjaran;
use App\Models\Wali;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class SiswaController extends Controller
{
    /**
     * Display a listing of the resource with filters.
     */
    public function index(Request $request): View
    {
        $taAktif = TahunAjaran::aktif()->first();

        $query = Siswa::query()->with(['kelasAktif', 'wali']);

        // Filter search: nama / NIS / NISN
        if ($search = trim((string) $request->input('q'))) {
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('nis', 'like', "%{$search}%")
                    ->orWhere('nisn', 'like', "%{$search}%");
            });
        }

        // Filter jenjang: Semua / TK / SD
        if ($jenjang = $request->input('jenjang')) {
            if (in_array($jenjang, ['TK', 'SD'])) {
                $query->where('jenjang', $jenjang);
            }
        }

        // Filter kelas
        if ($kelasId = $request->input('kelas_id')) {
            $query->whereHas('siswaKelas', function ($q) use ($kelasId, $taAktif) {
                $q->where('kelas_id', $kelasId);
                if ($taAktif) {
                    $q->where('tahun_ajaran_id', $taAktif->id);
                }
            });
        }

        $siswaList = $query->orderBy('nama', 'asc')->paginate(15)->withQueryString();

        $kelasList = Kelas::orderBy('jenjang', 'asc')->orderBy('nama', 'asc')->get();
        $waliList = Wali::orderBy('nama', 'asc')->get();

        return view('siswa.index', [
            'siswaList' => $siswaList,
            'kelasList' => $kelasList,
            'waliList' => $waliList,
            'taAktif' => $taAktif,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreSiswaRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        DB::transaction(function () use ($validated) {
            // Optional inline wali creation
            $waliId = $validated['wali_id'] ?? null;
            if (! empty($validated['nama_wali'])) {
                $wali = Wali::create([
                    'nama' => $validated['nama_wali'],
                    'hubungan' => $validated['hubungan_wali'] ?? 'Wali',
                    'no_hp' => $validated['no_hp_wali'] ?? null,
                    'email' => $validated['email_wali'] ?? null,
                    'alamat' => $validated['alamat_wali'] ?? null,
                ]);
                $waliId = $wali->id;
            }

            // Create siswa record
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
                'wali_id' => $waliId,
                'jenjang' => $validated['jenjang'],
                'status' => 'aktif',
            ]);

            // Create siswa_kelas record if class is provided
            $taAktif = TahunAjaran::aktif()->first();
            if (! empty($validated['kelas_id']) && $taAktif) {
                SiswaKelas::create([
                    'siswa_id' => $siswa->id,
                    'kelas_id' => $validated['kelas_id'],
                    'tahun_ajaran_id' => $taAktif->id,
                    'status' => 'baru',
                ]);
            }
        });

        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil disimpan.');
    }

    /**
     * Show the form for editing the given student.
     */
    public function edit(Siswa $siswa): View
    {
        return view('siswa.edit', [
            'siswa' => $siswa,
            'waliList' => Wali::orderBy('nama', 'asc')->get(),
        ]);
    }

    /**
     * Update the student record. Enrollment rows are left untouched.
     */
    public function update(UpdateSiswaRequest $request, Siswa $siswa): RedirectResponse
    {
        $siswa->update($request->validated());

        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil diperbarui.');
    }

    /**
     * Remove the student and their enrollment rows.
     */
    public function destroy(Siswa $siswa): RedirectResponse
    {
        DB::transaction(function () use ($siswa) {
            // Drop the enrollment rows first so no orphan records are left behind.
            $siswa->siswaKelas()->delete();
            $siswa->delete();
        });

        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil dihapus.');
    }
}
