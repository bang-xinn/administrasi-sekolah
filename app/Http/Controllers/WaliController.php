<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreWaliRequest;
use App\Http\Requests\UpdateWaliRequest;
use App\Models\Wali;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class WaliController extends Controller
{
    /**
     * Display a listing of the wali.
     */
    public function index(): View
    {
        return view('wali.index', [
            'waliList' => Wali::query()->orderBy('nama', 'asc')->paginate(15),
        ]);
    }

    /**
     * Show the dedicated edit form for the given wali.
     */
    public function edit(Wali $wali): View
    {
        return view('wali.edit', ['wali' => $wali]);
    }

    /**
     * Store a newly created wali in storage.
     */
    public function store(StoreWaliRequest $request): RedirectResponse
    {
        Wali::create($request->validated());

        return redirect()->route('wali.index')->with('success', 'Data wali berhasil disimpan.');
    }

    /**
     * Update the given wali.
     */
    public function update(UpdateWaliRequest $request, Wali $wali): RedirectResponse
    {
        $wali->update($request->validated());

        return redirect()->route('wali.index')->with('success', 'Data wali berhasil diperbarui.');
    }

    /**
     * Remove the wali, but only when no student is still linked to it.
     */
    public function destroy(Wali $wali): RedirectResponse
    {
        if ($wali->siswa()->exists()) {
            return redirect()->route('wali.index')
                ->with('error', 'Data wali tidak bisa dihapus karena masih terikat dengan data siswa');
        }

        $wali->delete();

        return redirect()->route('wali.index')->with('success', 'Data wali berhasil dihapus.');
    }
}
