<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSiswaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nis' => ['required', 'string', 'max:50', 'unique:siswa,nis'],
            'nisn' => ['nullable', 'string', 'digits:10', 'unique:siswa,nisn'],
            'nama' => ['required', 'string', 'max:255'],
            'jenis_kelamin' => ['required', 'in:L,P'],
            'agama' => ['nullable', 'string', 'in:Islam,Kristen,Katolik,Hindu,Buddha,Konghucu'],
            'tempat_lahir' => ['nullable', 'string', 'max:255'],
            'tgl_lahir' => ['nullable', 'date'],
            'alamat' => ['nullable', 'string'],
            'jenjang' => ['required', 'in:TK,SD'],
            'wali_id' => ['nullable', 'exists:wali,id'],
            'kelas_id' => ['nullable', 'exists:kelas,id'],

            // Optional new wali creation fields
            'nama_wali' => ['nullable', 'string', 'max:255'],
            'hubungan_wali' => ['nullable', 'string', 'max:50'],
            'no_hp_wali' => ['nullable', 'string', 'max:50'],
            'email_wali' => ['nullable', 'email', 'max:255'],
            'alamat_wali' => ['nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'nis.required' => 'NIS wajib diisi.',
            'nis.unique' => 'NIS sudah terdaftar.',
            'nis.max' => 'NIS maksimal 50 karakter.',
            'nisn.digits' => 'NISN harus tepat 10 digit angka.',
            'nisn.unique' => 'NISN sudah terdaftar.',
            'nama.required' => 'Nama lengkap wajib diisi.',
            'nama.max' => 'Nama lengkap maksimal 255 karakter.',
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih.',
            'jenis_kelamin.in' => 'Pilihan jenis kelamin tidak valid.',
            'agama.in' => 'Pilihan agama tidak valid.',
            'tgl_lahir.date' => 'Format tanggal lahir tidak valid.',
            'jenjang.required' => 'Jenjang wajib dipilih.',
            'jenjang.in' => 'Jenjang harus berupa TK atau SD.',
            'wali_id.exists' => 'Data wali terpilih tidak valid.',
            'kelas_id.exists' => 'Data kelas terpilih tidak valid.',
            'email_wali.email' => 'Format email wali tidak valid.',
        ];
    }
}
