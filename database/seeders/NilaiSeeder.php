<?php

namespace Database\Seeders;

use App\Models\Jadwal;
use App\Models\Mahasiswa;
use App\Models\Nilai;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class NilaiSeeder extends Seeder
{
    use WithoutModelEvents;

    private array $nilaiHuruf = ['A', 'AB', 'B', 'BC', 'C', 'CD', 'D', 'E'];

    public function run(): void
    {
        $mahasiswas = Mahasiswa::all();
        $jadwals = Jadwal::all();

        foreach ($mahasiswas as $mhs) {
            $ambilJadwal = $jadwals->random(min(6, $jadwals->count()));

            foreach ($ambilJadwal as $jadwal) {
                $nh = $this->nilaiHuruf[array_rand($this->nilaiHuruf)];
                $tugas = fake()->randomFloat(2, 50, 100);
                $uts = fake()->randomFloat(2, 40, 100);
                $uas = fake()->randomFloat(2, 40, 100);
                $nilaiAkhir = round(($tugas * 0.2) + ($uts * 0.35) + ($uas * 0.45), 2);

                $nhBaru = match (true) {
                    $nilaiAkhir >= 85 => 'A',
                    $nilaiAkhir >= 80 => 'AB',
                    $nilaiAkhir >= 70 => 'B',
                    $nilaiAkhir >= 65 => 'BC',
                    $nilaiAkhir >= 55 => 'C',
                    $nilaiAkhir >= 50 => 'CD',
                    $nilaiAkhir >= 40 => 'D',
                    default => 'E',
                };

                Nilai::updateOrCreate(
                    ['mahasiswa_id' => $mhs->id, 'jadwal_id' => $jadwal->id],
                    [
                        'tugas' => $tugas,
                        'uts' => $uts,
                        'uas' => $uas,
                        'nilai_akhir' => $nilaiAkhir,
                        'nilai_huruf' => $nhBaru,
                    ]
                );
            }
        }
    }
}
