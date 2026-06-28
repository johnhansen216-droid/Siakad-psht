<?php

namespace Database\Seeders;

use App\Models\TahunAkademik;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TahunAkademikSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $data = [
            ['tahun' => '2024/2025', 'semester' => 'Ganjil', 'status' => 'Tidak Aktif'],
            ['tahun' => '2024/2025', 'semester' => 'Genap', 'status' => 'Tidak Aktif'],
            ['tahun' => '2025/2026', 'semester' => 'Ganjil', 'status' => 'Tidak Aktif'],
            ['tahun' => '2025/2026', 'semester' => 'Genap', 'status' => 'Aktif'],
        ];

        foreach ($data as $item) {
            TahunAkademik::create($item);
        }
    }
}
