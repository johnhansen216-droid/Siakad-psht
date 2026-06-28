<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMataKuliahRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('mata_kuliah');

        return [
            'program_studi_id' => 'required|exists:program_studi,id',
            'kode' => 'required|max:20|unique:mata_kuliah,kode,'.$id,
            'nama' => 'required|max:100',
            'semester' => 'required|integer|min:1|max:14',
            'sks' => 'required|integer|min:1|max:24',
        ];
    }

    public function messages(): array
    {
        return [
            'program_studi_id.required' => 'Pilih program studi.',
            'kode.required' => 'Kode mata kuliah wajib diisi.',
            'kode.unique' => 'Kode mata kuliah sudah digunakan.',
            'nama.required' => 'Nama mata kuliah wajib diisi.',
        ];
    }
}
