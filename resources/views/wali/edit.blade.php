<x-app-layout title="Edit Wali Murid">
    <x-card title="Edit Wali Murid" subtitle="Perbarui data wali murid {{ $wali->nama }}">
        <x-slot name="actions">
            <x-button variant="outline" href="{{ route('wali.index') }}">
                Kembali
            </x-button>
        </x-slot>

        <form method="POST" action="{{ route('wali.update', $wali) }}">
            @csrf
            @method('PATCH')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-5 gap-y-3.5">
                <div class="md:col-span-2">
                    <h3 class="text-sm font-semibold text-ink-900">Data Wali</h3>
                </div>

                <div class="md:col-span-2">
                    <x-form-input
                        name="nama"
                        label="Nama lengkap"
                        :value="$wali->nama"
                        placeholder="Nama lengkap wali"
                        required
                    />
                </div>

                <x-form-select name="hubungan" label="Hubungan" required>
                    <option value="">-- Pilih Hubungan --</option>
                    @foreach (['Ayah', 'Ibu', 'Kakek', 'Nenek', 'Paman', 'Bibi', 'Wali Lainnya'] as $hubungan)
                        <option value="{{ $hubungan }}" @selected(old('hubungan', $wali->hubungan) === $hubungan)>{{ $hubungan }}</option>
                    @endforeach
                </x-form-select>

                <x-form-input
                    name="no_hp"
                    label="No. Handphone"
                    :value="$wali->no_hp"
                    placeholder="08xxxxxxxxxx"
                    required
                />

                <div class="md:col-span-2">
                    <x-form-input
                        name="email"
                        label="Email (opsional)"
                        type="email"
                        :value="$wali->email"
                        placeholder="email@contoh.com"
                    />
                </div>

                <div class="md:col-span-2">
                    <x-form-textarea
                        name="alamat"
                        label="Alamat (opsional)"
                        rows="2"
                        :value="$wali->alamat"
                        placeholder="Alamat domisili wali"
                    />
                </div>
            </div>

            <div class="flex items-center justify-end gap-2 mt-5 pt-5 border-t border-ash">
                <x-button variant="outline" href="{{ route('wali.index') }}">
                    Batal
                </x-button>
                <x-button type="submit" variant="primary">
                    Simpan Perubahan
                </x-button>
            </div>
        </form>
    </x-card>
</x-app-layout>
