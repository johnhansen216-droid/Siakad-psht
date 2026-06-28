<?php

namespace Database\Seeders;

use App\Models\Jadwal;
use App\Models\Mahasiswa;
use App\Models\Presensi;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PresensiSeeder extends Seeder
{
    use WithoutModelEvents;

    private array $status = ['Hadir', 'Hadir', 'Hadir', 'Hadir', 'Izin', 'Sakit', 'Alpha'];

    public function run(): void
    {
        $mahasiswas = Mahasiswa::all();
        $jadwals = Jadwal::all();
        $hariKeAngka = ['Senin' => 1, 'Selasa' => 2, 'Rabu' => 3, 'Kamis' => 4, 'Jumat' => 5, 'Sabtu' => 6];

        $tanggalMulai = Carbon::create(2025, 8, 18);

        foreach ($mahasiswas as $mhs) {
            foreach ($jadwals as $jadwal) {
                for ($minggu = 0; $minggu < 14; $minggu++) {
                    $hariIni = $hariKeAngka[$jadwal->hari];
                    $tglPertemuan = (clone $tanggalMulai)->addWeeks($minggu)->next($hariIni - 1);

                    $st = $this->status[array_rand($this->status)];

                    Presensi::create([
                        'mahasiswa_id' => $mhs->id,
                        'jadwal_id' => $jadwal->id,
                        'tanggal' => $tglPertemuan->format('Y-m-d'),
                        'status' => $st,
                    ]);
                }
            }
        }
    }
}
