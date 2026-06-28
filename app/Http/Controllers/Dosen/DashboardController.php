<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\DetailKrs;
use App\Models\Jadwal;
use App\Models\Nilai;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $dosen = auth()->user()->dosen;

        $hariIni = Carbon::now()->locale('id')->dayName;
        $hariMap = [
            'Monday' => 'Senin', 'Tuesday' => 'Selasa', 'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu',
        ];
        $hariDb = $hariMap[Carbon::now()->format('l')] ?? null;

        $jadwalHariIni = Jadwal::with('mataKuliah')
            ->where('dosen_id', $dosen->id)
            ->when($hariDb, fn ($q) => $q->where('hari', $hariDb))
            ->orderBy('jam_mulai')
            ->get();

        $totalJadwal = Jadwal::where('dosen_id', $dosen->id)->count();

        $totalMahasiswa = DetailKrs::whereHas('jadwal', fn ($q) => $q->where('dosen_id', $dosen->id))
            ->distinct('krs_id')
            ->count('krs_id');

        $belumDinilai = Nilai::whereHas('jadwal', fn ($q) => $q->where('dosen_id', $dosen->id))
            ->where('nilai_akhir', 0.00)
            ->count();

        return view('dosen.dashboard', compact('jadwalHariIni', 'totalJadwal', 'totalMahasiswa', 'belumDinilai'));
    }
}
