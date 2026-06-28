<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMahasiswaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('mahasiswa');

        return [
            'program_studi_id' => 'required|exists:program_studi,id',
            'dosen_wali_id' => 'nullable|exists:dosen,id',
            'nim' => 'required|max:20|unique:mahasiswa,nim,'.$id,
            'nama' => 'required|max:100',
            'angkatan' => 'required|digits:4',
            'jenis_kelamin' => 'required|in:L,P',
            'tempat_lahir' => 'nullable|max:100',
            'tanggal_lahir' => 'nullable|date',
            'alamat' => 'nullable',
            'no_hp' => 'nullable|max:20',
            'email' => 'nullable|email|max:100',
        ];
    }

    public function messages(): array
    {
        return [
            'program_studi_id.required' => 'Pilih program studi.',
            'nim.required' => 'NIM wajib diisi.',
            'nim.unique' => 'NIM sudah digunakan.',
            'nama.required' => 'Nama mahasiswa wajib diisi.',
            'angkatan.required' => 'Tahun angkatan wajib diisi.',
            'angkatan.digits' => 'Tahun angkatan harus 4 digit.',
        ];
    }
}
