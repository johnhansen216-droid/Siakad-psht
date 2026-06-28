<?php

namespace Database\Seeders;

use App\Models\Jadwal;
use App\Models\MataKuliah;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class JadwalSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $hari = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        $waktuMulai = ['07:00', '08:50', '10:40', '13:00', '14:50', '16:40'];
        $kelas = ['A', 'B', 'C', 'D', 'E'];

        $matkuls = MataKuliah::all();

        foreach ($matkuls as $mk) {
            $hariTerpilih = $hari[array_rand($hari)];
            $jamTerpilih = $waktuMulai[array_rand($waktuMulai)];

            $jamMulai = Carbon::createFromFormat('H:i', $jamTerpilih);
            $jamSelesai = (clone $jamMulai)->addMinutes($mk->sks * 50);

            Jadwal::create([
                'mata_kuliah_id' => $mk->id,
                'dosen_id' => fake()->numberBetween(1, 10),
                'tahun_akademik_id' => 4,
                'kelas' => $kelas[array_rand($kelas)],
                'hari' => $hariTerpilih,
                'jam_mulai' => $jamMulai->format('H:i:s'),
                'jam_selesai' => $jamSelesai->format('H:i:s'),
            ]);
        }
    }
}
