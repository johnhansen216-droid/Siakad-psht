<?php

namespace Database\Seeders;

use App\Models\Dosen;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DosenSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $dosenList = [
            ['username' => 'dosen1', 'name' => 'Dr. Ahmad Fauzi, M.T.', 'nidn' => '0010018501', 'jk' => 'L'],
            ['username' => 'dosen2', 'name' => 'Dr. Siti Rahmawati, M.Pd.', 'nidn' => '0010028602', 'jk' => 'P'],
            ['username' => 'dosen3', 'name' => 'Ir. Bambang Susilo, M.Eng.', 'nidn' => '0010038703', 'jk' => 'L'],
            ['username' => 'dosen4', 'name' => 'Dr. Dewi Sartika, S.E., M.M.', 'nidn' => '0010048804', 'jk' => 'P'],
            ['username' => 'dosen5', 'name' => 'Rudi Hartono, S.Kom., M.Kom.', 'nidn' => '0010058905', 'jk' => 'L'],
            ['username' => 'dosen6', 'name' => 'Dr. Rina Marlina, S.T., M.T.', 'nidn' => '0010069006', 'jk' => 'P'],
            ['username' => 'dosen7', 'name' => 'Agus Pratama, S.Si., M.Si.', 'nidn' => '0010079107', 'jk' => 'L'],
            ['username' => 'dosen8', 'name' => 'Nurul Hidayah, S.Pd., M.Pd.', 'nidn' => '0010089208', 'jk' => 'P'],
            ['username' => 'dosen9', 'name' => 'Hendra Gunawan, S.T., M.T.', 'nidn' => '0010099309', 'jk' => 'L'],
            ['username' => 'dosen10', 'name' => 'Dr. Fitriani, S.Kom., M.Kom.', 'nidn' => '0010109410', 'jk' => 'P'],
        ];

        foreach ($dosenList as $d) {
            $user = User::create([
                'username' => $d['username'],
                'name' => $d['name'],
                'email' => $d['username'].'@siakad.test',
                'password' => Hash::make('password'),
                'role' => 'dosen',
            ]);

            Dosen::create([
                'user_id' => $user->id,
                'nidn' => $d['nidn'],
                'nama' => $d['name'],
                'jenis_kelamin' => $d['jk'],
                'tempat_lahir' => fake()->city(),
                'tanggal_lahir' => fake()->date('Y-m-d', '1985-12-31'),
                'alamat' => fake()->address(),
                'no_hp' => '08'.fake()->numerify('##########'),
                'email' => $d['username'].'@siakad.test',
            ]);
        }
    }
}
