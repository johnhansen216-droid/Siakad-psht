<?php

namespace Database\Seeders;

use App\Models\MataKuliah;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MataKuliahSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $data = [
            // Teknik Sipil (prodi_id=1)
            ['program_studi_id' => 1, 'kode' => 'TS101', 'nama' => 'Matematika Teknik', 'sks' => 3, 'semester' => 1],
            ['program_studi_id' => 1, 'kode' => 'TS102', 'nama' => 'Fisika Dasar', 'sks' => 3, 'semester' => 1],
            ['program_studi_id' => 1, 'kode' => 'TS103', 'nama' => 'Mekanika Rekayasa', 'sks' => 3, 'semester' => 1],
            ['program_studi_id' => 1, 'kode' => 'TS201', 'nama' => 'Struktur Beton', 'sks' => 3, 'semester' => 3],
            ['program_studi_id' => 1, 'kode' => 'TS202', 'nama' => 'Mekanika Tanah', 'sks' => 2, 'semester' => 3],
            ['program_studi_id' => 1, 'kode' => 'TS203', 'nama' => 'Hidrologi', 'sks' => 3, 'semester' => 3],
            ['program_studi_id' => 1, 'kode' => 'TS301', 'nama' => 'Perencanaan Jalan Raya', 'sks' => 3, 'semester' => 5],
            ['program_studi_id' => 1, 'kode' => 'TS302', 'nama' => 'Rekayasa Gempa', 'sks' => 2, 'semester' => 5],

            // Teknik Mesin (prodi_id=2)
            ['program_studi_id' => 2, 'kode' => 'TM101', 'nama' => 'Kalkulus', 'sks' => 3, 'semester' => 1],
            ['program_studi_id' => 2, 'kode' => 'TM102', 'nama' => 'Kimia Dasar', 'sks' => 2, 'semester' => 1],
            ['program_studi_id' => 2, 'kode' => 'TM103', 'nama' => 'Menggambar Teknik', 'sks' => 3, 'semester' => 1],
            ['program_studi_id' => 2, 'kode' => 'TM201', 'nama' => 'Termodinamika', 'sks' => 3, 'semester' => 3],
            ['program_studi_id' => 2, 'kode' => 'TM202', 'nama' => 'Mekanika Fluida', 'sks' => 3, 'semester' => 3],
            ['program_studi_id' => 2, 'kode' => 'TM203', 'nama' => 'Material Teknik', 'sks' => 2, 'semester' => 3],
            ['program_studi_id' => 2, 'kode' => 'TM301', 'nama' => 'Perpindahan Panas', 'sks' => 3, 'semester' => 5],
            ['program_studi_id' => 2, 'kode' => 'TM302', 'nama' => 'Elemen Mesin', 'sks' => 3, 'semester' => 5],

            // Akuntansi (prodi_id=3)
            ['program_studi_id' => 3, 'kode' => 'AK101', 'nama' => 'Pengantar Akuntansi', 'sks' => 3, 'semester' => 1],
            ['program_studi_id' => 3, 'kode' => 'AK102', 'nama' => 'Ekonomi Mikro', 'sks' => 3, 'semester' => 1],
            ['program_studi_id' => 3, 'kode' => 'AK103', 'nama' => 'Matematika Ekonomi', 'sks' => 3, 'semester' => 1],
            ['program_studi_id' => 3, 'kode' => 'AK201', 'nama' => 'Akuntansi Keuangan', 'sks' => 3, 'semester' => 3],
            ['program_studi_id' => 3, 'kode' => 'AK202', 'nama' => 'Auditing', 'sks' => 3, 'semester' => 3],
            ['program_studi_id' => 3, 'kode' => 'AK203', 'nama' => 'Perpajakan', 'sks' => 2, 'semester' => 3],
            ['program_studi_id' => 3, 'kode' => 'AK301', 'nama' => 'Akuntansi Biaya', 'sks' => 3, 'semester' => 5],
            ['program_studi_id' => 3, 'kode' => 'AK302', 'nama' => 'Sistem Informasi Akuntansi', 'sks' => 3, 'semester' => 5],

            // Manajemen (prodi_id=4)
            ['program_studi_id' => 4, 'kode' => 'MN101', 'nama' => 'Pengantar Manajemen', 'sks' => 3, 'semester' => 1],
            ['program_studi_id' => 4, 'kode' => 'MN102', 'nama' => 'Ekonomi Makro', 'sks' => 3, 'semester' => 1],
            ['program_studi_id' => 4, 'kode' => 'MN103', 'nama' => 'Statistika Bisnis', 'sks' => 3, 'semester' => 1],
            ['program_studi_id' => 4, 'kode' => 'MN201', 'nama' => 'Manajemen Keuangan', 'sks' => 3, 'semester' => 3],
            ['program_studi_id' => 4, 'kode' => 'MN202', 'nama' => 'Manajemen SDM', 'sks' => 3, 'semester' => 3],
            ['program_studi_id' => 4, 'kode' => 'MN203', 'nama' => 'Manajemen Operasi', 'sks' => 2, 'semester' => 3],
            ['program_studi_id' => 4, 'kode' => 'MN301', 'nama' => 'Manajemen Pemasaran', 'sks' => 3, 'semester' => 5],
            ['program_studi_id' => 4, 'kode' => 'MN302', 'nama' => 'Kewirausahaan', 'sks' => 2, 'semester' => 5],

            // Informatika (prodi_id=5)
            ['program_studi_id' => 5, 'kode' => 'IF101', 'nama' => 'Algoritma & Pemrograman', 'sks' => 4, 'semester' => 1],
            ['program_studi_id' => 5, 'kode' => 'IF102', 'nama' => 'Logika Informatika', 'sks' => 3, 'semester' => 1],
            ['program_studi_id' => 5, 'kode' => 'IF103', 'nama' => 'Matematika Diskrit', 'sks' => 3, 'semester' => 1],
            ['program_studi_id' => 5, 'kode' => 'IF201', 'nama' => 'Struktur Data', 'sks' => 3, 'semester' => 3],
            ['program_studi_id' => 5, 'kode' => 'IF202', 'nama' => 'Basis Data', 'sks' => 3, 'semester' => 3],
            ['program_studi_id' => 5, 'kode' => 'IF203', 'nama' => 'Pemrograman Web', 'sks' => 3, 'semester' => 3],
            ['program_studi_id' => 5, 'kode' => 'IF301', 'nama' => 'Kecerdasan Buatan', 'sks' => 3, 'semester' => 5],
            ['program_studi_id' => 5, 'kode' => 'IF302', 'nama' => 'Rekayasa Perangkat Lunak', 'sks' => 3, 'semester' => 5],

            // Sistem Informasi (prodi_id=6)
            ['program_studi_id' => 6, 'kode' => 'SI101', 'nama' => 'Pemrograman Dasar', 'sks' => 3, 'semester' => 1],
            ['program_studi_id' => 6, 'kode' => 'SI102', 'nama' => 'Organisasi & Arsitektur Komputer', 'sks' => 3, 'semester' => 1],
            ['program_studi_id' => 6, 'kode' => 'SI103', 'nama' => 'Sistem Informasi Manajemen', 'sks' => 3, 'semester' => 1],
            ['program_studi_id' => 6, 'kode' => 'SI201', 'nama' => 'Analisis & Perancangan Sistem', 'sks' => 3, 'semester' => 3],
            ['program_studi_id' => 6, 'kode' => 'SI202', 'nama' => 'Interaksi Manusia & Komputer', 'sks' => 2, 'semester' => 3],
            ['program_studi_id' => 6, 'kode' => 'SI203', 'nama' => 'Manajemen Proyek TI', 'sks' => 3, 'semester' => 3],
            ['program_studi_id' => 6, 'kode' => 'SI301', 'nama' => 'Data Warehouse', 'sks' => 3, 'semester' => 5],
            ['program_studi_id' => 6, 'kode' => 'SI302', 'nama' => 'Keamanan Sistem Informasi', 'sks' => 3, 'semester' => 5],
        ];

        foreach ($data as $item) {
            MataKuliah::create($item);
        }
    }
}
