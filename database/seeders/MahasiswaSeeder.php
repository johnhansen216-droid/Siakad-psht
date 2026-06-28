<?php

namespace Database\Seeders;

use App\Models\Mahasiswa;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class MahasiswaSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $prodiIds = [1, 2, 3, 4, 5, 6];
        $dosenIds = range(1, 10);

        $namaLaki = [
            'Ahmad Rizki', 'Budi Santoso', 'Dwi Prasetyo', 'Eko Saputra', 'Fajar Nugroho',
            'Gilang Ramadhan', 'Haryo Wiryawan', 'Indra Permana', 'Joko Susilo', 'Kurniawan',
            'Muhammad Fikri', 'Nanda Pratama', 'Rizky Hidayat', 'Satria Wibawa', 'Teguh Setiawan',
        ];

        $namaPerempuan = [
            'Anisa Rahmawati', 'Citra Dewi', 'Dian Permata', 'Fitri Handayani', 'Indah Sari',
            'Lestari Wulandari', 'Maya Anggraini', 'Nadia Safitri', 'Putri Ayu', 'Ratna Kusuma',
            'Sari Indriyani', 'Tria Maharani', 'Vina Amalia', 'Winda Pratiwi', 'Zahra Aulia',
        ];

        $allNames = array_merge($namaLaki, $namaPerempuan);
        $genders = array_merge(array_fill(0, 15, 'L'), array_fill(0, 15, 'P'));

        foreach ($allNames as $i => $nama) {
            $no = $i + 1;
            $nim = '2024'.str_pad((string) $no, 4, '0', STR_PAD_LEFT);

            $user = User::create([
                'username' => 'mahasiswa'.$no,
                'name' => $nama,
                'email' => 'mahasiswa'.$no.'@siakad.test',
                'password' => Hash::make('password'),
                'role' => 'mahasiswa',
            ]);

            Mahasiswa::create([
                'user_id' => $user->id,
                'program_studi_id' => $prodiIds[array_rand($prodiIds)],
                'dosen_wali_id' => $dosenIds[array_rand($dosenIds)],
                'nim' => $nim,
                'nama' => $nama,
                'angkatan' => 2024,
                'jenis_kelamin' => $genders[$i],
                'tempat_lahir' => fake()->city(),
                'tanggal_lahir' => fake()->date('Y-m-d', '2005-12-31'),
                'alamat' => fake()->address(),
                'no_hp' => '08'.fake()->numerify('##########'),
                'email' => 'mahasiswa'.$no.'@siakad.test',
            ]);
        }
    }
}
