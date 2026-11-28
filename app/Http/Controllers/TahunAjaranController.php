<?php

namespace App\Http\Controllers;

use App\Models\TahunAjaran;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class TahunAjaranController extends Controller
{
    public function index(): View
    {
        $tahunAjaranList = TahunAjaran::query()
            ->orderBy('id', 'desc')
            ->get();

        $taAktif = TahunAjaran::aktif()->first();

        return view('tahun_ajaran.index', [
            'tahunAjaranList' => $tahunAjaranList,
            'taAktif' => $taAktif,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
        ], [
            'nama.required' => 'Nama tahun ajaran wajib diisi.',
            'nama.string' => 'Nama tahun ajaran tidak valid.',
            'nama.max' => 'Nama tahun ajaran maksimal 255 karakter.',
        ]);

        TahunAjaran::create([
            'tahun' => $validated['nama'],
            'aktif' => false,
        ]);

        return redirect()->route('tahun-ajaran.index')->with('success', 'Tahun ajaran berhasil ditambahkan.');
    }

    public function setAktif(TahunAjaran $tahunAjaran): RedirectResponse
    {
        DB::transaction(function () use ($tahunAjaran) {
            TahunAjaran::query()->update(['aktif' => false]);
            $tahunAjaran->update(['aktif' => true]);
        });

        return redirect()->route('tahun-ajaran.index')->with('success', 'Tahun ajaran berhasil diaktifkan.');
    }

    public function destroy(TahunAjaran $tahunAjaran): RedirectResponse
    {
        if ($tahunAjaran->aktif) {
            return redirect()->route('tahun-ajaran.index')->with('error', 'Tahun ajaran yang sedang aktif tidak dapat dihapus.');
        }

        $tahunAjaran->delete();

        return redirect()->route('tahun-ajaran.index')->with('success', 'Tahun ajaran berhasil dihapus.');
    }
}
