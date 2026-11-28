<x-app-layout title="Proses Naik Kelas">
    @php
        $totalSiswa = $siswaList->count();
    @endphp

    <div
        x-data="{
            terpilih: $el.dataset.terpilih ? $el.dataset.terpilih.split(',').filter((nilai) => nilai !== '') : [],
            totalSiswa: {{ $totalSiswa }},
            get semuaTerpilih() {
                return this.terpilih.length > 0 && this.terpilih.length === this.totalSiswa
            },
            toggleSemua(dicentang, root) {
                const kotak = Array.from(root.querySelectorAll('[data-siswa-checkbox]'))
                this.terpilih = dicentang ? kotak.map((el) => el.value) : []
            },
            sinkronkanKepala(el) {
                el.checked = this.semuaTerpilih
                el.indeterminate = this.terpilih.length > 0 && ! this.semuaTerpilih
            },
        }"
        data-terpilih="{{ implode(',', (array) old('siswa_id', [])) }}"
        class="space-y-5"
    >
        {{-- Header: title + active academic year --}}
        <div class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-ash bg-paper px-4 py-3">
            <div class="min-w-0">
                <h2 class="text-sm font-semibold text-ink-900">Proses Naik Kelas</h2>
                <p class="text-sm text-ink-600 mt-0.5">
                    Plotting siswa ke kelas baru &middot; Tahun ajaran aktif:
                    <span class="font-medium text-ink-900">{{ $taAktif?->tahun ?? 'belum diatur' }}</span>
                </p>
            </div>
            <span class="inline-flex items-center rounded-full border border-ash bg-canvas px-2.5 py-1 text-xs font-medium text-ink-600 whitespace-nowrap">
                {{ $jenjang ? 'Jenjang ' . $jenjang : 'Semua Jenjang' }}
            </span>
        </div>

        @if (! $taAktif)
            <div class="rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">
                Tahun ajaran aktif belum diatur, sehingga proses naik kelas belum dapat dijalankan.
            </div>
        @endif

        {{-- Card 1: Kelas Asal (reload halaman saat dipilih) --}}
        <x-card title="Kelas Asal" subtitle="Pilih kelas untuk menampilkan daftar siswanya">
            <form method="GET" action="{{ route('naik-kelas.index') }}" class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
                @if ($jenjang)
                    <input type="hidden" name="jenjang" value="{{ $jenjang }}">
                @endif

                <div class="sm:col-span-6">
                    <x-form-select name="kelas_asal_id" label="Kelas Asal" onchange="this.form.submit()">
                        <option value="">-- Pilih Kelas Asal --</option>
                        @foreach ($kelasList as $kelas)
                            <option value="{{ $kelas->id }}" @selected((string) request('kelas_asal_id') === (string) $kelas->id)>
                                {{ $kelas->nama }} ({{ $kelas->jenjang }})
                            </option>
                        @endforeach
                    </x-form-select>
                </div>

                <div class="sm:col-span-6 flex items-center gap-2">
                    <x-button type="submit" variant="primary" class="min-h-[44px]">
                        Tampilkan Siswa
                    </x-button>
                    @if ($kelasAsal)
                        <x-button variant="outline" href="{{ route('naik-kelas.index', array_filter(['jenjang' => $jenjang])) }}">
                            Reset
                        </x-button>
                    @endif
                </div>
            </form>
        </x-card>

        {{-- Card 2 + 3 share one form so the checkboxes reach the submit action --}}
        <form method="POST" action="{{ route('naik-kelas.store') }}" class="space-y-5">
            @csrf

            {{-- Card 2: Daftar Siswa Kelas Asal --}}
            <x-card title="Daftar Siswa" subtitle="Centang siswa yang akan dipindahkan ke kelas baru">
                @error('siswa_id')
                    <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-3 py-2 text-xs text-red-700">
                        {{ $message }}
                    </div>
                @enderror

                @if (! $kelasAsal)
                    <div class="rounded-xl border border-dashed border-brand-dashed bg-paper px-4 py-10 text-center">
                        <p class="text-sm font-medium text-ink-900">Belum ada kelas asal yang dipilih</p>
                        <p class="text-sm text-ink-600 mt-1">
                            Pilih kelas asal pada panel di atas untuk menampilkan daftar siswanya.
                        </p>
                    </div>
                @elseif ($siswaList->isEmpty())
                    <div class="rounded-xl border border-dashed border-brand-dashed bg-paper px-4 py-10 text-center">
                        <p class="text-sm font-medium text-ink-900">Belum ada siswa di {{ $kelasAsal->nama }}</p>
                        <p class="text-sm text-ink-600 mt-1">
                            Tidak ada siswa terdaftar pada kelas ini untuk tahun ajaran {{ $taAktif?->tahun ?? 'aktif' }}.
                        </p>
                    </div>
                @else
                    <div class="overflow-x-auto rounded-xl border border-ash">
                        <table class="w-full text-left text-sm">
                            <thead class="bg-paper text-ink-500 text-xs">
                                <tr>
                                    <th class="w-12 py-2.5 px-3 font-medium">
                                        <label class="flex items-center justify-center cursor-pointer" title="Pilih semua siswa">
                                            <input
                                                type="checkbox"
                                                class="h-4 w-4 rounded border-pebble text-electric cursor-pointer focus:ring-2 focus:ring-electric"
                                                x-effect="sinkronkanKepala($el)"
                                                @change="toggleSemua($event.target.checked, $root)"
                                                aria-label="Pilih semua siswa"
                                            >
                                        </label>
                                    </th>
                                    <th class="py-2.5 px-3 font-medium">NIS</th>
                                    <th class="py-2.5 px-3 font-medium">Nama</th>
                                    <th class="py-2.5 px-3 font-medium">Jenis Kelamin</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-ash bg-canvas">
                                @foreach ($siswaList as $siswa)
                                    <tr class="hover:bg-paper transition-colors duration-150">
                                        <td class="py-2.5 px-3">
                                            <input
                                                id="siswa-{{ $siswa->id }}"
                                                type="checkbox"
                                                name="siswa_id[]"
                                                value="{{ $siswa->id }}"
                                                data-siswa-checkbox
                                                x-model="terpilih"
                                                class="h-4 w-4 rounded border-pebble text-electric cursor-pointer focus:ring-2 focus:ring-electric"
                                                aria-label="Pilih {{ $siswa->nama }}"
                                            >
                                        </td>
                                        <td class="py-2.5 px-3 font-mono text-ink-900">{{ $siswa->nis }}</td>
                                        <td class="py-2.5 px-3">
                                            <label for="siswa-{{ $siswa->id }}" class="font-medium text-ink-900 cursor-pointer">
                                                {{ $siswa->nama }}
                                            </label>
                                        </td>
                                        <td class="py-2.5 px-3 text-ink-900">
                                            {{ $siswa->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <p class="mt-4 text-sm text-ink-600">
                        Terpilih <strong class="text-ink-900" x-text="terpilih.length"></strong>
                        dari <strong class="text-ink-900">{{ $totalSiswa }}</strong> siswa
                    </p>
                @endif
            </x-card>

            {{-- Card 3: Kelas Tujuan + aksi proses --}}
            <x-card title="Kelas Tujuan" subtitle="Pilih kelas baru lalu proses naik kelas">
                <div class="grid grid-cols-1 sm:grid-cols-12 gap-4 items-end">
                    <div class="sm:col-span-7">
                        <x-form-select name="kelas_tujuan_id" label="Pilih Kelas Tujuan" required>
                            <option value="">-- Pilih Kelas Tujuan --</option>
                            @foreach ($kelasTujuanList as $kelas)
                                <option value="{{ $kelas->id }}" @selected((string) old('kelas_tujuan_id') === (string) $kelas->id)>
                                    {{ $kelas->nama }} ({{ $kelas->jenjang }})
                                </option>
                            @endforeach
                        </x-form-select>
                    </div>

                    <div class="sm:col-span-5">
                        <x-button
                            type="submit"
                            variant="primary"
                            class="w-full justify-center py-2.5 min-h-[44px]"
                            x-bind:disabled="terpilih.length === 0"
                        >
                            Proses Naik Kelas
                        </x-button>
                    </div>
                </div>

                <p class="mt-3 text-sm text-ink-600" x-cloak x-show="terpilih.length === 0">
                    Centang minimal satu siswa pada daftar di atas untuk mengaktifkan tombol proses.
                </p>
            </x-card>
        </form>
    </div>
</x-app-layout>
