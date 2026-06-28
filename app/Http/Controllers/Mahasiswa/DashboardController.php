<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\DetailKrs;
use App\Models\Krs;
use App\Models\Nilai;

class DashboardController extends Controller
{
    public function index()
    {
        $mahasiswa = auth()->user()->mahasiswa;

        $krsAktif = Krs::with('tahunAkademik')
            ->where('mahasiswa_id', $mahasiswa->id)
            ->whereHas('tahunAkademik', fn ($q) => $q->where('status', 'Aktif'))
            ->where('status', 'Disetujui')
            ->first();

        $totalSks = 0;
        $totalMatkul = 0;
        $statusKrs = 'Belum Ada';

        if ($krsAktif) {
            $detailKrs = DetailKrs::with('jadwal.mataKuliah')
                ->where('krs_id', $krsAktif->id)
                ->get();

            $totalSks = $detailKrs->sum(fn ($d) => $d->jadwal?->mataKuliah?->sks ?? 0);
            $totalMatkul = $detailKrs->count();
            $statusKrs = 'Aktif';
        }

        $nilai = Nilai::with('jadwal.mataKuliah')
            ->where('mahasiswa_id', $mahasiswa->id)
            ->get();

        $ipk = 0;
        if ($nilai->isNotEmpty()) {
            $totalBobot = 0;
            $totalSksNilai = 0;
            $bobot = ['A' => 4, 'AB' => 3.5, 'B' => 3, 'BC' => 2.5, 'C' => 2, 'CD' => 1.5, 'D' => 1, 'E' => 0];

            foreach ($nilai as $n) {
                $sks = $n->jadwal?->mataKuliah?->sks ?? 0;
                $totalBobot += ($bobot[$n->nilai_huruf] ?? 0) * $sks;
                $totalSksNilai += $sks;
            }

            $ipk = $totalSksNilai > 0 ? round($totalBobot / $totalSksNilai, 2) : 0;
        }

        return view('mahasiswa.dashboard', compact('totalSks', 'totalMatkul', 'statusKrs', 'ipk'));
    }
}
