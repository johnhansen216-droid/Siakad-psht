<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AkunSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        User::create([
            'username' => 'admin',
            'name' => 'Administrator',
            'email' => 'admin@siakad.test',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        User::create([
            'username' => 'dosen',
            'name' => 'Dosen Tetap',
            'email' => 'dosen@siakad.test',
            'password' => Hash::make('dosen123'),
            'role' => 'dosen',
        ]);

        User::create([
            'username' => 'mahasiswa',
            'name' => 'Mahasiswa Aktif',
            'email' => 'mahasiswa@siakad.test',
            'password' => Hash::make('mahasiswa123'),
            'role' => 'mahasiswa',
        ]);
    }
}
