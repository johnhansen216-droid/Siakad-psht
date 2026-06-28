<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProgramStudiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('program_studi');

        return [
            'fakultas_id' => 'required|exists:fakultas,id',
            'kode' => 'required|max:10|unique:program_studi,kode,'.$id,
            'nama' => 'required|max:100',
            'jenjang' => 'required|in:D3,D4,S1,S2,S3',
        ];
    }

    public function messages(): array
    {
        return [
            'fakultas_id.required' => 'Pilih fakultas.',
            'kode.required' => 'Kode prodi wajib diisi.',
            'kode.unique' => 'Kode prodi sudah digunakan.',
            'nama.required' => 'Nama prodi wajib diisi.',
        ];
    }
}
