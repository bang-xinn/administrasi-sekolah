<x-app-layout title="Edit Siswa">
    <x-card title="Edit Data Siswa" subtitle="Perbarui data siswa {{ $siswa->nama }}">
        <x-slot name="actions">
            <x-button variant="outline" href="{{ route('siswa.index') }}">
                Kembali
            </x-button>
        </x-slot>

        <form method="POST" action="{{ route('siswa.update', $siswa) }}">
            @csrf
            @method('PATCH')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-5 gap-y-3.5">
                <div class="md:col-span-2">
                    <h3 class="text-sm font-semibold text-ink-900">Data Pribadi</h3>
                </div>

                <x-form-input
                    name="nis"
                    label="NIS"
                    :value="$siswa->nis"
                    placeholder="Nomor Induk Siswa"
                    required
                />
                <x-form-input
                    name="nisn"
                    label="NISN"
                    :value="$siswa->nisn"
                    placeholder="10 digit (opsional)"
                />

                <div class="md:col-span-2">
                    <x-form-input
                        name="nama"
                        label="Nama lengkap"
                        :value="$siswa->nama"
                        placeholder="Nama lengkap siswa"
                        required
                    />
                </div>

                <x-form-select name="jenis_kelamin" label="Jenis kelamin" required>
                    <option value="">-- Pilih --</option>
                    <option value="L" @selected(old('jenis_kelamin', $siswa->jenis_kelamin) === 'L')>Laki-laki</option>
                    <option value="P" @selected(old('jenis_kelamin', $siswa->jenis_kelamin) === 'P')>Perempuan</option>
                </x-form-select>

                <x-form-select name="agama" label="Agama">
                    <option value="">-- Pilih Agama --</option>
                    @foreach (['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'] as $agama)
                        <option value="{{ $agama }}" @selected(old('agama', $siswa->agama) === $agama)>{{ $agama }}</option>
                    @endforeach
                </x-form-select>

                <x-form-input
                    name="tempat_lahir"
                    label="Tempat lahir"
                    :value="$siswa->tempat_lahir"
                    placeholder="Kota kelahiran"
                />
                <x-form-input
                    name="tgl_lahir"
                    label="Tanggal lahir"
                    type="date"
                    :value="$siswa->tgl_lahir?->format('Y-m-d')"
                />

                <div class="md:col-span-2 mt-1 pt-3 border-t border-ash">
                    <h3 class="text-sm font-semibold text-ink-900">Data Wali &amp; Penempatan</h3>
                </div>

                <x-form-select name="wali_id" label="Wali Murid">
                    <option value="">-- Pilih Data Wali Terdaftar --</option>
                    @foreach ($waliList as $wali)
                        <option value="{{ $wali->id }}" @selected((string) old('wali_id', $siswa->wali_id) === (string) $wali->id)>
                            {{ $wali->nama }} ({{ $wali->hubungan ?? 'Wali' }}){{ $wali->no_hp ? ' - ' . $wali->no_hp : '' }}
                        </option>
                    @endforeach
                </x-form-select>

                <x-form-select name="jenjang" label="Jenjang" required>
                    <option value="">-- Pilih Jenjang --</option>
                    <option value="TK" @selected(old('jenjang', $siswa->jenjang) === 'TK')>TK</option>
                    <option value="SD" @selected(old('jenjang', $siswa->jenjang) === 'SD')>SD</option>
                </x-form-select>

                <div class="md:col-span-2">
                    <x-form-textarea
                        name="alamat"
                        label="Alamat"
                        rows="2"
                        :value="$siswa->alamat"
                        placeholder="Alamat domisili siswa"
                    />
                </div>

                <div class="md:col-span-2">
                    <span class="block text-sm font-medium text-ink-900 mb-1.5">Kelas saat ini</span>
                    <div class="w-full rounded-md border border-ash bg-paper px-3 py-2 text-sm text-ink-900">
                        {{ $siswa->kelasAktif?->nama ?? 'Belum ditempatkan' }}
                    </div>
                    <p class="text-xs text-ink-500 mt-1">
                        Penempatan kelas tidak diubah dari halaman ini.
                    </p>
                </div>
            </div>

            <div class="flex items-center justify-end gap-2 mt-5 pt-5 border-t border-ash">
                <x-button variant="outline" href="{{ route('siswa.index') }}">
                    Batal
                </x-button>
                <x-button type="submit" variant="primary">
                    Simpan Perubahan
                </x-button>
            </div>
        </form>
    </x-card>
</x-app-layout>
