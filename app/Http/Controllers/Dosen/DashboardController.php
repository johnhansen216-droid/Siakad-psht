<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\DetailKrs;
use App\Models\Jadwal;
use App\Models\Nilai;
use App\Models\TahunAkademik;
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

        $jadwalPerHari = Jadwal::where('dosen_id', $dosen->id)
            ->selectRaw('hari, COUNT(*) as count')
            ->groupBy('hari')
            ->pluck('count', 'hari');

        $hariUrut = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        $jadwalChart = collect($hariUrut)->map(fn ($h) => [
            'label' => $h,
            'count' => $jadwalPerHari[$h] ?? 0,
        ]);

        $taAktif = TahunAkademik::where('status', 'Aktif')->first();
        $totalSksDiajar = Jadwal::with('mataKuliah')
            ->where('dosen_id', $dosen->id)
            ->when($taAktif, fn ($q) => $q->where('tahun_akademik_id', $taAktif->id))
            ->get()
            ->sum(fn ($j) => $j->mataKuliah?->sks ?? 0);

        return view('dosen.dashboard', compact(
            'jadwalHariIni', 'totalJadwal', 'totalMahasiswa', 'belumDinilai',
            'jadwalChart', 'totalSksDiajar',
        ));
    }
}
