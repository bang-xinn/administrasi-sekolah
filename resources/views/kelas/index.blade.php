<x-app-layout title="Data Kelas">
    <x-card title="Daftar Kelas" subtitle="Kelola data kelas aktif TK & SD">
        <x-slot name="actions">
            <div class="flex items-center gap-2">
                <span class="hidden sm:inline-flex items-center px-3 py-1 bg-paper border border-ash rounded-full text-xs font-medium text-ink-600 whitespace-nowrap">
                    Tahun Ajaran Aktif: {{ $taAktif ? $taAktif->tahun : 'Belum diatur' }}
                </span>
                <x-button
                    variant="primary"
                    x-on:click="$dispatch('open-modal', 'tambah-kelas')"
                >
                    Tambah Kelas
                </x-button>
            </div>
        </x-slot>

        {{-- Table Data Kelas --}}
        <div class="overflow-x-auto rounded-xl border border-ash">
            <table class="w-full text-left text-sm">
                <thead class="bg-paper text-ink-500 text-xs">
                    <tr>
                        <th class="py-2.5 px-3 font-medium">Nama Kelas</th>
                        <th class="py-2.5 px-3 font-medium">Jenjang</th>
                        <th class="py-2.5 px-3 font-medium">Jumlah Siswa</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-ash bg-canvas">
                    @forelse ($kelasList as $kelas)
                        <tr class="hover:bg-paper transition-colors duration-150">
                            <td class="py-2.5 px-3">
                                <div class="font-medium text-ink-900">{{ $kelas->nama }}</div>
                            </td>
                            <td class="py-2.5 px-3">
                                <span class="inline-block px-2.5 py-0.5 text-xs font-medium rounded-full bg-paper text-ink-700">
                                    {{ $kelas->jenjang }}
                                </span>
                            </td>
                            <td class="py-2.5 px-3 text-ink-900">
                                <span class="font-medium">{{ $kelas->jumlah_siswa }}</span>
                                <span class="text-ink-600">siswa</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="py-10 text-center text-ink-600">
                                <p class="font-medium text-ink-900 text-sm">Belum ada data kelas</p>
                                <p class="text-sm text-ink-600 mt-1">
                                    Silakan tambahkan kelas melalui tombol "Tambah Kelas".
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if ($kelasList->hasPages())
            <div class="mt-4 pt-3 border-t border-ash">
                {{ $kelasList->links() }}
            </div>
        @endif
    </x-card>

    {{-- Modal Tambah Kelas --}}
    <x-modal name="tambah-kelas" :show="$errors->any()" max-width="md" focusable>
        <div class="p-6">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <h2 class="text-base font-semibold text-ink-900">Tambah Kelas</h2>
                    <p class="text-sm text-ink-600 mt-0.5">Lengkapi data kelas baru.</p>
                </div>
                <button
                    type="button"
                    x-on:click="$dispatch('close-modal', 'tambah-kelas')"
                    aria-label="Tutup"
                    class="shrink-0 inline-flex items-center justify-center w-11 h-11 rounded-lg text-ink-600 hover:bg-paper hover:text-ink-900 transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-electric"
                >
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <form method="POST" action="{{ route('kelas.store') }}" class="mt-5 space-y-3.5">
                @csrf

                <x-form-input
                    name="nama"
                    label="Nama kelas"
                    placeholder="Contoh: TK A, Kelas 1A"
                    required
                />

                <x-form-select name="jenjang" label="Jenjang" required>
                    <option value="">-- Pilih Jenjang --</option>
                    <option value="TK" @selected(old('jenjang') === 'TK')>TK</option>
                    <option value="SD" @selected(old('jenjang') === 'SD')>SD</option>
                </x-form-select>

                <div class="rounded-lg border border-ash bg-paper px-3 py-2.5 text-sm text-ink-600">
                    Tahun ajaran aktif:
                    <span class="font-medium text-ink-900">{{ $taAktif ? $taAktif->tahun : 'Belum diatur' }}</span>
                    <span class="block mt-1 leading-relaxed">
                        Penempatan siswa per tahun ajaran diatur melalui modul Data Siswa.
                    </span>
                </div>

                <div class="flex items-center justify-end gap-2 pt-2">
                    <x-button type="button" variant="outline" x-on:click="$dispatch('close-modal', 'tambah-kelas')">
                        Batal
                    </x-button>
                    <x-button type="submit" variant="primary">
                        Simpan Kelas
                    </x-button>
                </div>
            </form>
        </div>
    </x-modal>
</x-app-layout>
