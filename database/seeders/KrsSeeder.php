<?php

namespace Database\Seeders;

use App\Models\Krs;
use App\Models\Mahasiswa;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class KrsSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $mahasiswas = Mahasiswa::all();

        foreach ($mahasiswas as $mhs) {
            Krs::create([
                'mahasiswa_id' => $mhs->id,
                'tahun_akademik_id' => 4,
                'tanggal_pengisian' => now()->subDays(rand(1, 30))->format('Y-m-d'),
                'status' => 'Disetujui',
            ]);
        }
    }
}
