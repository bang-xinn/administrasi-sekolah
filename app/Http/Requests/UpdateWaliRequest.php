<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateWaliRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama' => ['required', 'string', 'max:255'],
            'hubungan' => ['required', 'string', 'in:Ayah,Ibu,Kakek,Nenek,Paman,Bibi,Wali Lainnya'],
            'no_hp' => ['required', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255'],
            'alamat' => ['nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'nama.required' => 'Nama lengkap wajib diisi.',
            'nama.max' => 'Nama lengkap maksimal 255 karakter.',
            'hubungan.required' => 'Hubungan wajib dipilih.',
            'hubungan.in' => 'Pilihan hubungan tidak valid.',
            'no_hp.required' => 'No. handphone wajib diisi.',
            'no_hp.max' => 'No. handphone maksimal 50 karakter.',
            'email.email' => 'Format email tidak valid.',
            'email.max' => 'Email maksimal 255 karakter.',
        ];
    }
}
