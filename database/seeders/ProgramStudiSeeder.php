<?php

namespace Database\Seeders;

use App\Models\ProgramStudi;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProgramStudiSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $data = [
            ['fakultas_id' => 1, 'kode' => 'TS', 'nama' => 'Teknik Sipil', 'jenjang' => 'S1'],
            ['fakultas_id' => 1, 'kode' => 'TM', 'nama' => 'Teknik Mesin', 'jenjang' => 'S1'],
            ['fakultas_id' => 2, 'kode' => 'AK', 'nama' => 'Akuntansi', 'jenjang' => 'S1'],
            ['fakultas_id' => 2, 'kode' => 'MN', 'nama' => 'Manajemen', 'jenjang' => 'S1'],
            ['fakultas_id' => 3, 'kode' => 'IF', 'nama' => 'Informatika', 'jenjang' => 'S1'],
            ['fakultas_id' => 3, 'kode' => 'SI', 'nama' => 'Sistem Informasi', 'jenjang' => 'S1'],
        ];

        foreach ($data as $item) {
            ProgramStudi::create($item);
        }
    }
}
