<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreKelasRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama' => [
                'required',
                'string',
                'max:255',
                Rule::unique('kelas', 'nama')->where('jenjang', $this->input('jenjang')),
            ],
            'jenjang' => ['required', 'string', 'in:TK,SD'],
        ];
    }

    public function messages(): array
    {
        return [
            'nama.required' => 'Nama kelas wajib diisi.',
            'nama.max' => 'Nama kelas maksimal 255 karakter.',
            'nama.unique' => 'Nama kelas sudah ada pada jenjang ini.',
            'jenjang.required' => 'Jenjang wajib dipilih.',
            'jenjang.in' => 'Jenjang harus berupa TK atau SD.',
        ];
    }
}
