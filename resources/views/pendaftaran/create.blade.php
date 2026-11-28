<x-app-layout title="Pendaftaran Siswa Baru">
    <x-card title="Formulir Pendaftaran Siswa Baru" subtitle="Lengkapi data calon siswa TK & SD pada tahun ajaran aktif">
        <form method="POST" action="{{ route('pendaftaran.store') }}">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-5 gap-y-3.5">
                {{-- ===== Data Pribadi ===== --}}
                <div class="md:col-span-2">
                    <h3 class="text-sm font-semibold text-ink-900">Data Pribadi</h3>
                    <p class="text-sm text-ink-600 mt-0.5">Identitas calon siswa.</p>
                </div>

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

                <div class="md:col-span-2">
                    <x-form-input
                        name="nama"
                        label="Nama lengkap"
                        placeholder="Nama lengkap calon siswa"
                        required
                    />
                </div>

                <x-form-select name="jenis_kelamin" label="Jenis kelamin" required>
                    <option value="">-- Pilih --</option>
                    <option value="L" @selected(old('jenis_kelamin') === 'L')>Laki-laki</option>
                    <option value="P" @selected(old('jenis_kelamin') === 'P')>Perempuan</option>
                </x-form-select>

                <x-form-select name="agama" label="Agama">
                    <option value="">-- Pilih Agama --</option>
                    @foreach (['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'] as $agama)
                        <option value="{{ $agama }}" @selected(old('agama') === $agama)>{{ $agama }}</option>
                    @endforeach
                </x-form-select>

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

                {{-- ===== Data Wali ===== --}}
                <div class="md:col-span-2 pt-3 mt-1 border-t border-ash">
                    <h3 class="text-sm font-semibold text-ink-900">Data Wali</h3>
                    <p class="text-sm text-ink-600 mt-0.5">Data wali murid dan alamat tempat tinggal.</p>
                </div>

                <x-form-select name="wali_id" label="Wali Murid">
                    <option value="">-- Pilih Data Wali Terdaftar --</option>
                    @foreach ($waliList as $wali)
                        <option value="{{ $wali->id }}" @selected((string) old('wali_id') === (string) $wali->id)>
                            {{ $wali->nama }}{{ $wali->hubungan ? ' (' . $wali->hubungan . ')' : '' }}{{ $wali->no_hp ? ' - ' . $wali->no_hp : '' }}
                        </option>
                    @endforeach
                </x-form-select>

                <x-form-textarea
                    name="alamat"
                    label="Alamat"
                    rows="2"
                    placeholder="Alamat domisili siswa"
                />

                {{-- ===== Data Penempatan ===== --}}
                <div class="md:col-span-2 pt-3 mt-1 border-t border-ash">
                    <h3 class="text-sm font-semibold text-ink-900">Data Penempatan</h3>
                    <p class="text-sm text-ink-600 mt-0.5">
                        Tahun ajaran aktif:
                        <span class="font-medium text-ink-900">{{ $taAktif ? $taAktif->tahun : 'belum diatur' }}</span>
                    </p>
                </div>

                <x-form-select name="jenjang" label="Jenjang" required id="reg-jenjang">
                    <option value="">-- Pilih Jenjang --</option>
                    <option value="TK" @selected(old('jenjang', $jenjangAwal) === 'TK')>TK</option>
                    <option value="SD" @selected(old('jenjang', $jenjangAwal) === 'SD')>SD</option>
                </x-form-select>

                <x-form-select name="kelas_id" label="Kelas" required id="reg-kelas">
                    <option value="">-- Pilih Kelas --</option>
                    @foreach ($kelasList as $kelas)
                        <option
                            value="{{ $kelas->id }}"
                            data-jenjang="{{ $kelas->jenjang }}"
                            @selected((string) old('kelas_id') === (string) $kelas->id)
                        >
                            {{ $kelas->nama }} ({{ $kelas->jenjang }})
                        </option>
                    @endforeach
                </x-form-select>
            </div>

            {{-- Actions --}}
            <div class="flex items-center justify-end gap-2 pt-5 mt-5 border-t border-ash">
                <x-button href="{{ route('siswa.index') }}" variant="outline">Batal</x-button>
                <x-button type="submit" variant="primary">Simpan Pendaftaran</x-button>
            </div>
        </form>
    </x-card>

    {{-- Keep the class dropdown limited to the selected jenjang --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const jenjangSelect = document.getElementById('reg-jenjang');
            const kelasSelect = document.getElementById('reg-kelas');

            if (!jenjangSelect || !kelasSelect) {
                return;
            }

            const filterKelas = () => {
                const selectedJenjang = jenjangSelect.value;

                kelasSelect.querySelectorAll('option').forEach((opt) => {
                    if (!opt.value) {
                        return;
                    }

                    const match = !selectedJenjang || opt.getAttribute('data-jenjang') === selectedJenjang;
                    opt.style.display = match ? '' : 'none';
                    opt.disabled = !match;
                });

                const current = kelasSelect.selectedOptions[0];
                if (current && current.disabled) {
                    kelasSelect.value = '';
                }
            };

            jenjangSelect.addEventListener('change', filterKelas);
            filterKelas();
        });
    </script>
</x-app-layout>
