<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreNaikKelasRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'siswa_id' => ['required', 'array', 'min:1'],
            'siswa_id.*' => ['integer', 'exists:siswa,id'],
            'kelas_tujuan_id' => ['required', 'integer', 'exists:kelas,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'siswa_id.required' => 'Pilih minimal satu siswa yang akan diproses.',
            'siswa_id.array' => 'Data siswa yang dipilih tidak valid.',
            'siswa_id.min' => 'Pilih minimal satu siswa yang akan diproses.',
            'siswa_id.*.integer' => 'Data siswa yang dipilih tidak valid.',
            'siswa_id.*.exists' => 'Ada siswa terpilih yang datanya tidak ditemukan.',
            'kelas_tujuan_id.required' => 'Kelas tujuan wajib dipilih.',
            'kelas_tujuan_id.integer' => 'Kelas tujuan tidak valid.',
            'kelas_tujuan_id.exists' => 'Kelas tujuan tidak ditemukan.',
        ];
    }
}
