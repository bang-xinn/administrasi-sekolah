<x-app-layout title="Dashboard">
    <div class="space-y-5">
        {{-- Stat Overview: Hero (left) + Secondary (right) --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
            {{-- Hero Card: total active students --}}
            <div class="lg:col-span-2 self-start rounded-2xl border border-ash bg-canvas p-6 sm:p-8 flex flex-col justify-between">
                <div>
                    <p class="text-sm font-medium text-ink-600">Total Siswa Aktif</p>
                    <p class="mt-4 text-4xl md:text-5xl font-medium leading-none tracking-tight text-ink-900">{{ $totalSiswaAktif }}</p>
                </div>
                <p class="mt-8 pt-5 border-t border-ash text-sm text-ink-500">
                    Gabungan siswa jenjang TK dan SD pada tahun ajaran {{ $taAktif ? $taAktif->tahun : 'aktif' }}.
                </p>
            </div>

            {{-- Secondary Cards --}}
            <div class="grid grid-cols-1 sm:grid-cols-3 lg:grid-cols-1 lg:auto-rows-fr gap-5">
                <x-stat-card
                    class="h-full"
                    label="Siswa TK (Aktif)"
                    :value="$countSiswaTk"
                    subtext="Jenjang Taman Kanak-Kanak"
                />
                <x-stat-card
                    class="h-full"
                    label="Siswa SD (Aktif)"
                    :value="$countSiswaSd"
                    subtext="Jenjang Sekolah Dasar"
                />
                <x-stat-card
                    class="h-full"
                    label="Jumlah Kelas"
                    :value="$countKelas"
                    :subtext="$taAktif ? 'Tahun Ajaran ' . $taAktif->tahun : 'Semua jenjang'"
                />
            </div>
        </div>

        {{-- Middle Row: Siswa per Kelas (Wide) & Pintasan (Narrow) --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
            {{-- Wide Card: Siswa per Kelas --}}
            <div class="lg:col-span-8">
                <x-card title="Siswa per Kelas" subtitle="Distribusi siswa per kelas pada tahun ajaran aktif">
                    @if ($totalSiswaDiKelas == 0)
                        {{-- Empty State --}}
                        <div class="py-12 text-center">
                            <p class="text-sm font-medium text-ink-900">Belum ada data siswa di kelas</p>
                            <p class="text-sm text-ink-600 mt-1 max-w-sm mx-auto">
                                Belum ada siswa yang ditempatkan pada kelas untuk tahun ajaran {{ $taAktif ? $taAktif->tahun : 'aktif' }}.
                            </p>
                            <div class="mt-4">
                                <x-button variant="outline" href="{{ route('siswa.index') }}">
                                    Buka Data Siswa
                                </x-button>
                            </div>
                        </div>
                    @else
                        {{-- Lightweight CSS Bar Chart --}}
                        <div class="space-y-3 pt-2">
                            @foreach ($siswaPerKelas as $item)
                                @php
                                    $percentage = $maxSiswa > 0 ? round(($item->jumlah_siswa / $maxSiswa) * 100) : 0;
                                @endphp
                                <div>
                                    <div class="flex items-center justify-between text-sm mb-1.5">
                                        <span class="font-medium text-ink-900">
                                            {{ $item->nama }}
                                            <span class="text-ink-500 text-xs font-normal">({{ $item->jenjang }})</span>
                                        </span>
                                        <span class="font-medium text-ink-900">{{ $item->jumlah_siswa }} siswa</span>
                                    </div>
                                    <div class="w-full h-2.5 bg-paper rounded-full overflow-hidden">
                                        <div
                                            class="h-full bg-brand-accent rounded-full transition-all duration-300"
                                            style="width: {{ max($percentage, 2) }}%;"
                                        ></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </x-card>
            </div>

            {{-- Narrow Card: Pintasan --}}
            <div class="lg:col-span-4">
                <x-card title="Pintasan" subtitle="Aksi cepat administrasi sekolah">
                    <div class="space-y-3 pt-1">
                        <div>
                            <x-button
                                variant="primary"
                                href="{{ route('siswa.index') }}#tambah-siswa"
                                class="w-full justify-center"
                            >
                                Tambah Siswa
                            </x-button>
                        </div>

                        <div>
                            <x-button
                                variant="outline"
                                href="{{ route('pendaftaran.create') }}"
                                class="w-full justify-center"
                            >
                                Pendaftaran Baru
                            </x-button>
                        </div>

                        <div>
                            <x-button
                                variant="outline"
                                href="{{ route('naik-kelas.index') }}"
                                class="w-full justify-center"
                            >
                                Proses Naik Kelas
                            </x-button>
                        </div>
                    </div>

                    <div class="mt-6 pt-4 border-t border-ash text-sm text-ink-600">
                        <p class="font-medium text-ink-900 mb-1">Catatan Akses</p>
                        <p class="leading-relaxed">
                            Naik kelas menambahkan penempatan baru pada tahun ajaran aktif. Riwayat kelas sebelumnya tetap tersimpan.
                        </p>
                    </div>
                </x-card>
            </div>
        </div>

        {{-- Full-width Dashed Placeholder --}}
        <div class="rounded-xl border border-dashed border-brand-dashed bg-canvas p-6 text-center">
            <p class="text-sm font-medium text-ink-600">
                Ringkasan kas harian/bulanan: tahap 2, menunggu aturan keuangan dari sekolah
            </p>
        </div>
    </div>
</x-app-layout>
