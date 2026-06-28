<?php

namespace Database\Seeders;

use App\Models\DetailKrs;
use App\Models\Jadwal;
use App\Models\Krs;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DetailKrsSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $krsList = Krs::all();
        $jadwals = Jadwal::all();

        foreach ($krsList as $krs) {
            $ambilJadwal = $jadwals->random(min(6, $jadwals->count()));

            foreach ($ambilJadwal as $jadwal) {
                DetailKrs::create([
                    'krs_id' => $krs->id,
                    'jadwal_id' => $jadwal->id,
                ]);
            }
        }
    }
}
