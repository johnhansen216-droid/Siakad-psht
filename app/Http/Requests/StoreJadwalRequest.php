<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreJadwalRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('jadwal');

        return [
            'mata_kuliah_id' => 'required|exists:mata_kuliah,id',
            'dosen_id' => 'required|exists:dosen,id',
            'tahun_akademik_id' => 'required|exists:tahun_akademik,id',
            'kelas' => 'required|max:10',
            'hari' => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required|after:jam_mulai',
        ];
    }

    public function messages(): array
    {
        return [
            'mata_kuliah_id.required' => 'Pilih mata kuliah.',
            'dosen_id.required' => 'Pilih dosen.',
            'tahun_akademik_id.required' => 'Pilih tahun akademik.',
            'kelas.required' => 'Kelas wajib diisi.',
            'jam_selesai.after' => 'Jam selesai harus setelah jam mulai.',
        ];
    }
}
