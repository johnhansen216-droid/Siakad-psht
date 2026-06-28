<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreFakultasRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('fakulta');

        return [
            'kode' => 'required|max:10|unique:fakultas,kode,'.$id,
            'nama' => 'required|max:100',
        ];
    }

    public function messages(): array
    {
        return [
            'kode.required' => 'Kode fakultas wajib diisi.',
            'kode.unique' => 'Kode fakultas sudah digunakan.',
            'nama.required' => 'Nama fakultas wajib diisi.',
        ];
    }
}
