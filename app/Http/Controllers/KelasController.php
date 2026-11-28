<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreKelasRequest;
use App\Models\Kelas;
use App\Models\TahunAjaran;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class KelasController extends Controller
{
    /**
     * Display a listing of the kelas.
     */
    public function index(): View
    {
        $taAktif = TahunAjaran::aktif()->first();
        $taId = $taAktif?->id;

        // Kelas itself is not tied to a year in this schema; the enrollment count
        // is scoped to the active year so the list matches the dashboard.
        $kelasList = Kelas::query()
            ->withCount(['siswaKelas as jumlah_siswa' => function ($query) use ($taId) {
                if ($taId) {
                    $query->where('tahun_ajaran_id', $taId);
                }
            }])
            ->orderBy('jenjang', 'asc')
            ->orderBy('nama', 'asc')
            ->paginate(15);

        return view('kelas.index', [
            'kelasList' => $kelasList,
            'taAktif' => $taAktif,
        ]);
    }

    /**
     * Store a newly created kelas in storage.
     */
    public function store(StoreKelasRequest $request): RedirectResponse
    {
        Kelas::create($request->validated());

        return redirect()->route('kelas.index')->with('success', 'Data kelas berhasil disimpan.');
    }
}
