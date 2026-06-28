<?php

namespace Database\Seeders;

use App\Models\Fakultas;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FakultasSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $data = [
            ['kode' => 'FT', 'nama' => 'Fakultas Teknik'],
            ['kode' => 'FE', 'nama' => 'Fakultas Ekonomi'],
            ['kode' => 'FIK', 'nama' => 'Fakultas Ilmu Komputer'],
        ];

        foreach ($data as $item) {
            Fakultas::create($item);
        }
    }
}
