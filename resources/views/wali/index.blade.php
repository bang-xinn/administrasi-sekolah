<x-app-layout title="Data Wali Murid">
    <x-card
        title="Daftar Wali Murid"
        subtitle="Kelola data wali murid TK & SD"
        x-data="{ deleteAction: '', deleteLabel: '' }"
    >
        <x-slot name="actions">
            <x-button
                variant="primary"
                x-on:click="$dispatch('open-modal', 'tambah-wali')"
            >
                Tambah Wali
            </x-button>
        </x-slot>

        {{-- Table Data Wali --}}
        <div class="overflow-x-auto rounded-xl border border-ash">
            <table class="w-full text-left text-sm">
                <thead class="bg-paper text-ink-500 text-xs">
                    <tr>
                        <th class="py-2.5 px-3 font-medium">Nama Wali</th>
                        <th class="py-2.5 px-3 font-medium">Hubungan</th>
                        <th class="py-2.5 px-3 font-medium">No. HP</th>
                        <th class="py-2.5 px-3 font-medium">Email</th>
                        <th class="py-2.5 px-3 font-medium">Alamat</th>
                        <th class="py-2.5 px-3 font-medium text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-ash bg-canvas">
                    @forelse ($waliList as $wali)
                        <tr class="hover:bg-paper transition-colors duration-150">
                            <td class="py-2.5 px-3">
                                <div class="font-medium text-ink-900">{{ $wali->nama }}</div>
                            </td>
                            <td class="py-2.5 px-3">
                                @if ($wali->hubungan)
                                    <span class="inline-block px-2.5 py-0.5 text-xs font-medium rounded-full bg-paper text-ink-700">
                                        {{ $wali->hubungan }}
                                    </span>
                                @else
                                    <span class="text-ink-400">-</span>
                                @endif
                            </td>
                            <td class="py-2.5 px-3 text-ink-900">
                                @if ($wali->no_hp)
                                    <span class="font-mono">{{ $wali->no_hp }}</span>
                                @else
                                    <span class="text-ink-400">-</span>
                                @endif
                            </td>
                            <td class="py-2.5 px-3 text-ink-900">
                                @if ($wali->email)
                                    <div class="max-w-[220px] truncate" title="{{ $wali->email }}">{{ $wali->email }}</div>
                                @else
                                    <span class="text-ink-400">-</span>
                                @endif
                            </td>
                            <td class="py-2.5 px-3 text-ink-900">
                                @if ($wali->alamat)
                                    <div class="max-w-[260px] truncate" title="{{ $wali->alamat }}">{{ $wali->alamat }}</div>
                                @else
                                    <span class="text-ink-400">-</span>
                                @endif
                            </td>
                            <td class="py-1.5 px-3">
                                <div class="flex items-center justify-end gap-1.5">
                                    <a
                                        href="{{ route('wali.edit', $wali) }}"
                                        title="Edit data wali"
                                        class="inline-flex items-center gap-1.5 px-3 py-2 min-h-[44px] rounded-lg border border-ash text-ink-900 text-xs font-medium hover:bg-paper transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-electric"
                                    >
                                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                                        </svg>
                                        Edit
                                    </a>
                                    <button
                                        type="button"
                                        @click="deleteAction = $el.dataset.action; deleteLabel = $el.dataset.label; $dispatch('open-modal', 'hapus-wali')"
                                        data-action="{{ route('wali.destroy', $wali) }}"
                                        data-label="{{ $wali->nama }}"
                                        title="Hapus data wali"
                                        class="inline-flex items-center gap-1.5 px-3 py-2 min-h-[44px] rounded-lg border border-red-200 text-red-600 text-xs font-medium hover:bg-red-50 transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-red-200"
                                    >
                                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                                        </svg>
                                        Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-10 text-center text-ink-400">
                                <p class="font-medium text-ink-900 text-sm">Belum ada data wali murid</p>
                                <p class="text-sm text-ink-600 mt-1">
                                    Silakan tambahkan data wali murid melalui tombol "Tambah Wali".
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if ($waliList->hasPages())
            <div class="mt-4 pt-3 border-t border-ash">
                {{ $waliList->links() }}
            </div>
        @endif

        {{-- Modal Konfirmasi Hapus Wali --}}
        <x-modal name="hapus-wali" max-width="md" focusable>
            <div class="p-6">
                <div class="flex items-start gap-3">
                    <div class="shrink-0 w-10 h-10 rounded-full bg-red-50 flex items-center justify-center">
                        <svg class="h-5 w-5 text-red-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-base font-semibold text-ink-900">Hapus Data Wali</h2>
                        <p class="text-sm text-ink-600 mt-1 leading-relaxed">
                            Apakah Anda yakin ingin menghapus data ini? Tindakan ini tidak dapat dibatalkan.
                        </p>
                        <p class="mt-2 text-sm font-medium text-ink-900" x-text="deleteLabel"></p>
                    </div>
                </div>

                <form method="POST" :action="deleteAction" class="mt-5 flex items-center justify-end gap-2">
                    @csrf
                    @method('DELETE')
                    <x-button type="button" variant="outline" x-on:click="$dispatch('close-modal', 'hapus-wali')">
                        Batal
                    </x-button>
                    <x-button type="submit" variant="danger">
                        Hapus
                    </x-button>
                </form>
            </div>
        </x-modal>
    </x-card>

    {{-- Modal Tambah Wali --}}
    <x-modal name="tambah-wali" :show="$errors->any()" max-width="lg" focusable>
        <div class="p-6">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <h2 class="text-base font-semibold text-ink-900">Tambah Wali Murid</h2>
                    <p class="text-sm text-ink-600 mt-0.5">Lengkapi data wali murid baru.</p>
                </div>
                <button
                    type="button"
                    x-on:click="$dispatch('close-modal', 'tambah-wali')"
                    aria-label="Tutup"
                    class="shrink-0 inline-flex items-center justify-center w-11 h-11 rounded-lg text-ink-600 hover:bg-paper hover:text-ink-900 transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-electric"
                >
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <form method="POST" action="{{ route('wali.store') }}" class="mt-5 space-y-3.5">
                @csrf

                <x-form-input
                    name="nama"
                    label="Nama lengkap"
                    placeholder="Nama lengkap wali"
                    required
                />

                <x-form-select name="hubungan" label="Hubungan" required>
                    <option value="">-- Pilih Hubungan --</option>
                    @foreach (['Ayah', 'Ibu', 'Kakek', 'Nenek', 'Paman', 'Bibi', 'Wali Lainnya'] as $hubungan)
                        <option value="{{ $hubungan }}" @selected(old('hubungan') === $hubungan)>{{ $hubungan }}</option>
                    @endforeach
                </x-form-select>

                <x-form-input
                    name="no_hp"
                    label="No. Handphone"
                    placeholder="08xxxxxxxxxx"
                    required
                />

                <x-form-input
                    name="email"
                    label="Email (opsional)"
                    type="email"
                    placeholder="email@contoh.com"
                />

                <x-form-textarea
                    name="alamat"
                    label="Alamat (opsional)"
                    rows="2"
                    placeholder="Alamat domisili wali"
                />

                <div class="flex items-center justify-end gap-2 pt-2">
                    <x-button type="button" variant="outline" x-on:click="$dispatch('close-modal', 'tambah-wali')">
                        Batal
                    </x-button>
                    <x-button type="submit" variant="primary">
                        Simpan Wali
                    </x-button>
                </div>
            </form>
        </div>
    </x-modal>
</x-app-layout>
