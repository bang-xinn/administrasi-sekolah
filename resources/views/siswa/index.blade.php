<x-app-layout title="Data Siswa">
    <div x-data="{ deleteAction: '', deleteLabel: '' }" class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
        {{-- Left Column: Data Siswa List (col-span-7) --}}
        <div class="lg:col-span-7">
            <x-card title="Daftar Siswa" subtitle="Kelola dan pantau data siswa aktif TK & SD">
                {{-- Filter Bar --}}
                <form method="GET" action="{{ route('siswa.index') }}" class="mb-5 pb-4 border-b border-ash space-y-3">
                    <div class="grid grid-cols-1 sm:grid-cols-12 gap-2.5">
                        {{-- Search Input (nama / NIS / NISN) --}}
                        <div class="sm:col-span-5">
                            <input
                                type="text"
                                name="q"
                                value="{{ request('q') }}"
                                placeholder="Cari nama, NIS, atau NISN..."
                                class="w-full rounded-md border border-ink-950 bg-canvas px-3 py-2 text-sm text-ink-900 placeholder-ink-500 transition-colors duration-200 focus:outline-none focus:border-electric focus:ring-2 focus:ring-electric"
                            >
                        </div>

                        {{-- Filter Rombel (kelas) --}}
                        <div class="sm:col-span-4">
                            <select
                                name="kelas_id"
                                class="w-full rounded-md border border-ink-950 bg-canvas px-2.5 py-2 text-sm text-ink-900 transition-colors duration-200 focus:outline-none focus:border-electric focus:ring-2 focus:ring-electric"
                            >
                                <option value="">Semua Rombel</option>
                                @foreach ($kelasList as $kelas)
                                    <option value="{{ $kelas->id }}" {{ request('kelas_id') == $kelas->id ? 'selected' : '' }}>
                                        {{ $kelas->nama }} ({{ $kelas->jenjang }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Filter Jenjang --}}
                        <div class="sm:col-span-3">
                            <select
                                name="jenjang"
                                class="w-full rounded-md border border-ink-950 bg-canvas px-2.5 py-2 text-sm text-ink-900 transition-colors duration-200 focus:outline-none focus:border-electric focus:ring-2 focus:ring-electric"
                            >
                                <option value="">Semua Jenjang</option>
                                <option value="TK" {{ request('jenjang') == 'TK' ? 'selected' : '' }}>Jenjang TK</option>
                                <option value="SD" {{ request('jenjang') == 'SD' ? 'selected' : '' }}>Jenjang SD</option>
                            </select>
                        </div>
                    </div>

                    <div class="flex items-center justify-between text-sm pt-1">
                        <span class="text-ink-600">
                            Total: <strong class="text-ink-900">{{ $siswaList->total() }}</strong> siswa
                        </span>
                        <div class="flex items-center space-x-2">
                            @if (request()->hasAny(['q', 'jenjang', 'kelas_id']))
                                <a
                                    href="{{ route('siswa.index') }}"
                                    class="text-ink-600 hover:text-red-600 underline text-sm transition-colors duration-200"
                                >
                                    Reset Filter
                                </a>
                            @endif
                            <x-button type="submit" variant="primary" class="px-3">
                                Terapkan Filter
                            </x-button>
                        </div>
                    </div>
                </form>

                {{-- Table Data Siswa --}}
                <div class="overflow-x-auto rounded-xl border border-ash">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-paper text-ink-500 text-xs">
                            <tr>
                                <th class="py-2.5 px-3 font-medium">Nama</th>
                                <th class="py-2.5 px-3 font-medium">NIS</th>
                                <th class="py-2.5 px-3 font-medium">Kelas</th>
                                <th class="py-2.5 px-3 font-medium">Status</th>
                                <th class="py-2.5 px-3 font-medium text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-ash bg-canvas">
                            @forelse ($siswaList as $siswa)
                                <tr class="hover:bg-paper transition-colors duration-150">
                                    <td class="py-2.5 px-3 text-ink-900">
                                        <div class="font-medium text-ink-900">{{ $siswa->nama }}</div>
                                        <div class="text-xs text-ink-500">
                                            {{ $siswa->jenjang }} &middot; {{ $siswa->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}
                                        </div>
                                    </td>
                                    <td class="py-2.5 px-3 text-ink-900">
                                        <span class="font-mono">{{ $siswa->nis }}</span>
                                        @if ($siswa->nisn)
                                            <div class="text-xs text-ink-500 font-mono">NISN: {{ $siswa->nisn }}</div>
                                        @endif
                                    </td>
                                    <td class="py-2.5 px-3 text-ink-900">
                                        @if ($siswa->kelasAktif)
                                            <span class="font-medium">{{ $siswa->kelasAktif->nama }} ({{ $siswa->kelasAktif->jenjang }})</span>
                                        @else
                                            <span class="text-ink-400 italic">Belum ada</span>
                                        @endif
                                    </td>
                                    <td class="py-2.5 px-3">
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 text-xs font-medium rounded-full {{ $siswa->status === 'aktif' ? 'bg-mint text-green-700' : 'bg-paper text-ink-600' }}">
                                            <span class="h-1.5 w-1.5 rounded-full {{ $siswa->status === 'aktif' ? 'bg-green-600' : 'bg-ink-400' }}"></span>
                                            {{ ucfirst($siswa->status) }}
                                        </span>
                                    </td>
                                    <td class="py-1.5 px-3">
                                        <div class="flex items-center justify-end gap-1.5">
                                            <a
                                                href="{{ route('siswa.edit', $siswa) }}"
                                                title="Edit data siswa"
                                                class="inline-flex items-center gap-1.5 px-3 py-2 min-h-[44px] rounded-lg border border-ash text-ink-900 text-xs font-medium hover:bg-paper transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-electric"
                                            >
                                                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                                                </svg>
                                                Edit
                                            </a>
                                            <button
                                                type="button"
                                                @click="deleteAction = $el.dataset.action; deleteLabel = $el.dataset.label; $dispatch('open-modal', 'hapus-siswa')"
                                                data-action="{{ route('siswa.destroy', $siswa) }}"
                                                data-label="{{ $siswa->nama }}"
                                                title="Hapus data siswa"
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
                                    <td colspan="5" class="py-10 text-center text-ink-400">
                                        <p class="font-medium text-ink-900 text-sm">Tidak ada data siswa ditemukan</p>
                                        <p class="text-sm text-ink-600 mt-1">
                                            Silakan sesuaikan kriteria pencarian atau tambahkan siswa baru melalui formulir di samping.
                                        </p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                @if ($siswaList->hasPages())
                    <div class="mt-4 pt-3 border-t border-ash">
                        {{ $siswaList->links() }}
                    </div>
                @endif
            </x-card>
        </div>

        {{-- Right Column: Form Tambah Siswa (col-span-5) --}}
        <div class="lg:col-span-5" id="tambah-siswa">
            <x-card title="Tambah Siswa" subtitle="Lengkapi formulir pendaftaran siswa baru">
                <form method="POST" action="{{ route('siswa.store') }}" class="space-y-3.5">
                    @csrf

                    {{-- Baris NIS & NISN --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <x-form-input
                            name="nis"
                            label="NIS"
                            placeholder="Nomor Induk Siswa"
                            required
                        />
                        <x-form-input
                            name="nisn"
                            label="NISN"
                            placeholder="10 digit (opsional)"
                        />
                    </div>

                    {{-- Nama Lengkap --}}
                    <x-form-input
                        name="nama"
                        label="Nama lengkap"
                        placeholder="Nama lengkap siswa"
                        required
                    />

                    {{-- Baris Jenjang & Jenis Kelamin --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <x-form-select name="jenjang" label="Jenjang" required id="form-jenjang">
                            <option value="">-- Pilih Jenjang --</option>
                            <option value="TK" {{ old('jenjang') == 'TK' ? 'selected' : '' }}>TK</option>
                            <option value="SD" {{ old('jenjang') == 'SD' ? 'selected' : '' }}>SD</option>
                        </x-form-select>

                        <x-form-select name="jenis_kelamin" label="Jenis kelamin" required>
                            <option value="">-- Pilih --</option>
                            <option value="L" {{ old('jenis_kelamin') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="P" {{ old('jenis_kelamin') == 'P' ? 'selected' : '' }}>Perempuan</option>
                        </x-form-select>
                    </div>

                    {{-- Rombel (Tahun Ajaran Aktif) --}}
                    <x-form-select name="kelas_id" label="Rombel (Tahun Ajaran Aktif)" id="form-kelas">
                        <option value="">-- Pilih Rombel (Opsional) --</option>
                        @foreach ($kelasList as $kelas)
                            <option
                                value="{{ $kelas->id }}"
                                data-jenjang="{{ $kelas->jenjang }}"
                                {{ old('kelas_id') == $kelas->id ? 'selected' : '' }}
                            >
                                {{ $kelas->nama }} ({{ $kelas->jenjang }})
                            </option>
                        @endforeach
                    </x-form-select>

                    {{-- Baris Tempat & Tanggal Lahir --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <x-form-input
                            name="tempat_lahir"
                            label="Tempat lahir"
                            placeholder="Kota kelahiran"
                        />
                        <x-form-input
                            name="tgl_lahir"
                            label="Tanggal lahir"
                            type="date"
                        />
                    </div>

                    {{-- Agama --}}
                    <x-form-select name="agama" label="Agama">
                        <option value="">-- Pilih Agama --</option>
                        @foreach (['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'] as $agm)
                            <option value="{{ $agm }}" {{ old('agama') == $agm ? 'selected' : '' }}>
                                {{ $agm }}
                            </option>
                        @endforeach
                    </x-form-select>

                    {{-- Alamat --}}
                    <x-form-textarea
                        name="alamat"
                        label="Alamat"
                        rows="2"
                        placeholder="Alamat domisili siswa"
                    />

                    {{-- Wali (Select existing wali) --}}
                    <div>
                        <x-form-select name="wali_id" label="Wali Murid">
                            <option value="">-- Pilih Data Wali Terdaftar --</option>
                            @foreach ($waliList as $wali)
                                <option value="{{ $wali->id }}" {{ old('wali_id') == $wali->id ? 'selected' : '' }}>
                                    {{ $wali->nama }} ({{ $wali->hubungan ?? 'Wali' }}){{ $wali->no_hp ? ' - ' . $wali->no_hp : '' }}
                                </option>
                            @endforeach
                        </x-form-select>

                        {{-- Collapsible minimal Tambah Wali Baru --}}
                        <details class="mt-2 text-sm rounded-lg border border-ash bg-paper p-3">
                            <summary class="font-medium text-electric cursor-pointer hover:underline select-none">
                                + Tambah wali baru (jika belum ada di daftar)
                            </summary>
                            <div class="space-y-2.5 mt-3 pt-3 border-t border-ash">
                                <x-form-input
                                    name="nama_wali"
                                    label="Nama wali"
                                    placeholder="Nama orang tua / wali"
                                />
                                <div class="grid grid-cols-2 gap-2">
                                    <x-form-input
                                        name="hubungan_wali"
                                        label="Hubungan"
                                        placeholder="Ayah / Ibu / Wali"
                                    />
                                    <x-form-input
                                        name="no_hp_wali"
                                        label="No. Handphone"
                                        placeholder="08..."
                                    />
                                </div>
                                <x-form-input
                                    name="email_wali"
                                    label="Email wali"
                                    type="email"
                                    placeholder="email@wali.com"
                                />
                                <x-form-textarea
                                    name="alamat_wali"
                                    label="Alamat wali"
                                    rows="2"
                                    placeholder="Alamat domisili orang tua/wali"
                                />
                            </div>
                        </details>
                    </div>

                    {{-- Action Buttons: Simpan & Batal --}}
                    <div class="flex items-center space-x-2 pt-3 border-t border-ash">
                        <x-button type="submit" variant="primary" class="flex-1">
                            Simpan Data Siswa
                        </x-button>
                        <x-button type="reset" variant="outline" onclick="window.location.href='{{ route('siswa.index') }}'">
                            Batal
                        </x-button>
                    </div>
                </form>
            </x-card>
        </div>

        {{-- Modal Konfirmasi Hapus Siswa --}}
        <x-modal name="hapus-siswa" max-width="md" focusable>
            <div class="p-6">
                <div class="flex items-start gap-3">
                    <div class="shrink-0 w-10 h-10 rounded-full bg-red-50 flex items-center justify-center">
                        <svg class="h-5 w-5 text-red-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-base font-semibold text-ink-900">Hapus Data Siswa</h2>
                        <p class="text-sm text-ink-600 mt-1 leading-relaxed">
                            Apakah Anda yakin ingin menghapus data ini? Tindakan ini tidak dapat dibatalkan.
                        </p>
                        <p class="mt-2 text-sm font-medium text-ink-900" x-text="deleteLabel"></p>
                    </div>
                </div>

                <form method="POST" :action="deleteAction" class="mt-5 flex items-center justify-end gap-2">
                    @csrf
                    @method('DELETE')
                    <x-button type="button" variant="outline" x-on:click="$dispatch('close-modal', 'hapus-siswa')">
                        Batal
                    </x-button>
                    <x-button type="submit" variant="danger">
                        Hapus
                    </x-button>
                </form>
            </div>
        </x-modal>
    </div>

    {{-- Clean script to filter kelas options by selected jenjang --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const jenjangSelect = document.getElementById('form-jenjang');
            const kelasSelect = document.getElementById('form-kelas');

            if (jenjangSelect && kelasSelect) {
                const filterKelas = () => {
                    const selectedJenjang = jenjangSelect.value;
                    const options = kelasSelect.querySelectorAll('option');

                    options.forEach(opt => {
                        if (!opt.value) return; // Keep default prompt option
                        const optJenjang = opt.getAttribute('data-jenjang');
                        if (!selectedJenjang || optJenjang === selectedJenjang) {
                            opt.style.display = '';
                            opt.disabled = false;
                        } else {
                            opt.style.display = 'none';
                            opt.disabled = true;
                        }
                    });

                    // If currently selected option is now disabled, reset value
                    const currentSelected = kelasSelect.selectedOptions[0];
                    if (currentSelected && currentSelected.disabled) {
                        kelasSelect.value = '';
                    }
                };

                jenjangSelect.addEventListener('change', filterKelas);
                filterKelas();
            }
        });
    </script>
</x-app-layout>
