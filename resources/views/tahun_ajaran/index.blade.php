<x-app-layout title="Data Tahun Ajaran">
    <x-card
        title="Data Tahun Ajaran"
        subtitle="Kelola daftar tahun ajaran dan tentukan tahun ajaran aktif"
        x-data="{ deleteAction: '', deleteLabel: '' }"
    >
        <x-slot name="actions">
            <x-button
                variant="primary"
                x-on:click="$dispatch('open-modal', 'tambah-tahun-ajaran')"
            >
                Tambah TA Baru
            </x-button>
        </x-slot>

        {{-- Table Data Tahun Ajaran --}}
        <div class="overflow-x-auto rounded-xl border border-ash">
            <table class="w-full text-left text-sm">
                <thead class="bg-paper text-ink-500 text-xs">
                    <tr>
                        <th class="py-2.5 px-3 font-medium">Tahun Ajaran</th>
                        <th class="py-2.5 px-3 font-medium">Status</th>
                        <th class="py-2.5 px-3 font-medium text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-ash bg-canvas">
                    @forelse ($tahunAjaranList as $ta)
                        <tr class="hover:bg-paper transition-colors duration-150">
                            <td class="py-2.5 px-3 text-ink-900">
                                <div class="font-medium text-ink-900">{{ $ta->tahun }}</div>
                            </td>
                            <td class="py-2.5 px-3">
                                @if ($ta->aktif)
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 text-xs font-medium rounded-full bg-mint text-green-700">
                                        <span class="h-1.5 w-1.5 rounded-full bg-green-600"></span>
                                        Aktif
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 text-xs font-medium rounded-full bg-paper text-ink-600">
                                        <span class="h-1.5 w-1.5 rounded-full bg-ink-400"></span>
                                        Tidak Aktif
                                    </span>
                                @endif
                            </td>
                            <td class="py-1.5 px-3">
                                <div class="flex items-center justify-end gap-1.5">
                                    @if (! $ta->aktif)
                                        <form method="POST" action="{{ route('tahun-ajaran.setAktif', $ta) }}" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <x-button type="submit" variant="outline" class="inline-flex items-center gap-1.5 px-3 py-2 min-h-[44px] rounded-lg border border-ash text-ink-900 text-xs font-medium hover:bg-paper transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-electric">
                                                Jadikan Aktif
                                            </x-button>
                                        </form>
                                        <button
                                            type="button"
                                            @click="deleteAction = $el.dataset.action; deleteLabel = $el.dataset.label; $dispatch('open-modal', 'hapus-tahun-ajaran')"
                                            data-action="{{ route('tahun-ajaran.destroy', $ta) }}"
                                            data-label="{{ $ta->tahun }}"
                                            title="Hapus tahun ajaran"
                                            class="inline-flex items-center gap-1.5 px-3 py-2 min-h-[44px] rounded-lg border border-red-200 text-red-600 text-xs font-medium hover:bg-red-50 transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-red-200"
                                        >
                                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                                            </svg>
                                            Hapus
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="py-10 text-center text-ink-400">
                                <p class="font-medium text-ink-900 text-sm">Belum ada data tahun ajaran</p>
                                <p class="mt-1 text-sm text-ink-600">Klik "Tambah TA Baru" untuk menambahkan tahun ajaran.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Modal Konfirmasi Hapus Tahun Ajaran --}}
        <x-modal name="hapus-tahun-ajaran" max-width="md" focusable>
            <div class="p-6">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <h2 class="text-base font-semibold text-ink-900">Hapus Data Tahun Ajaran</h2>
                        <p class="text-sm text-ink-600 mt-0.5">Tindakan ini tidak dapat dibatalkan.</p>
                    </div>
                    <button
                        type="button"
                        x-on:click="$dispatch('close-modal', 'hapus-tahun-ajaran')"
                        aria-label="Tutup"
                        class="shrink-0 inline-flex items-center justify-center w-11 h-11 rounded-lg text-ink-600 hover:bg-paper hover:text-ink-900 transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-electric"
                    >
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
                <p class="mt-4 text-sm text-ink-700">
                    Anda yakin ingin menghapus tahun ajaran <strong x-text="deleteLabel"></strong>?
                </p>
                <form method="POST" :action="deleteAction" class="mt-5 flex items-center justify-end gap-2">
                    @csrf
                    @method('DELETE')
                    <x-button type="button" variant="outline" x-on:click="$dispatch('close-modal', 'hapus-tahun-ajaran')">
                        Batal
                    </x-button>
                    <x-button type="submit" variant="danger">
                        Hapus
                    </x-button>
                </form>
            </div>
        </x-modal>
    </x-card>

    {{-- Modal Tambah Tahun Ajaran --}}
    <x-modal name="tambah-tahun-ajaran" :show="$errors->any()" max-width="lg" focusable>
        <div class="p-6">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <h2 class="text-base font-semibold text-ink-900">Tambah Tahun Ajaran Baru</h2>
                    <p class="text-sm text-ink-600 mt-0.5">Tambahkan tahun ajaran baru ke dalam sistem.</p>
                </div>
                <button
                    type="button"
                    x-on:click="$dispatch('close-modal', 'tambah-tahun-ajaran')"
                    aria-label="Tutup"
                    class="shrink-0 inline-flex items-center justify-center w-11 h-11 rounded-lg text-ink-600 hover:bg-paper hover:text-ink-900 transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-electric"
                >
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <form method="POST" action="{{ route('tahun-ajaran.store') }}" class="mt-5 space-y-3.5">
                @csrf
                <x-form-input
                    name="nama"
                    label="Nama Tahun Ajaran"
                    placeholder="Contoh: 2027/2028"
                    required
                />

                <div class="flex items-center justify-end gap-2 pt-2">
                    <x-button type="button" variant="outline" x-on:click="$dispatch('close-modal', 'tambah-tahun-ajaran')">
                        Batal
                    </x-button>
                    <x-button type="submit" variant="primary">
                        Simpan
                    </x-button>
                </div>
            </form>
        </div>
    </x-modal>
</x-app-layout>
