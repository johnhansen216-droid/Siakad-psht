<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $this->call([
            AkunSeeder::class,
            FakultasSeeder::class,
            ProgramStudiSeeder::class,
            TahunAkademikSeeder::class,
            DosenSeeder::class,
            MahasiswaSeeder::class,
            MataKuliahSeeder::class,
            JadwalSeeder::class,
            KrsSeeder::class,
            DetailKrsSeeder::class,
            NilaiSeeder::class,
            PresensiSeeder::class,
        ]);
    }
}
