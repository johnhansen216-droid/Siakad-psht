<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Nilai;
use App\Models\TahunAkademik;

class KhsController extends Controller
{
    public function index()
    {
        $mahasiswa = auth()->user()->mahasiswa;

        $nilaiPerTa = Nilai::with(['jadwal.mataKuliah', 'jadwal.tahunAkademik'])
            ->where('mahasiswa_id', $mahasiswa->id)
            ->whereHas('jadwal', fn ($q) => $q->whereNotNull('tahun_akademik_id'))
            ->get()
            ->groupBy(fn ($n) => $n->jadwal?->tahun_akademik_id);

        $daftarTa = TahunAkademik::whereIn('id', $nilaiPerTa->keys())
            ->orderBy('tahun', 'desc')
            ->orderBy('semester', 'desc')
            ->get();

        $bobot = ['A' => 4, 'AB' => 3.5, 'B' => 3, 'BC' => 2.5, 'C' => 2, 'CD' => 1.5, 'D' => 1, 'E' => 0];
        $totalBobot = 0;
        $totalSksKumulatif = 0;

        $khsPerTa = $daftarTa->map(function ($ta) use ($nilaiPerTa, $bobot, &$totalBobot, &$totalSksKumulatif) {
            $nilaiList = $nilaiPerTa->get($ta->id, collect());
            $sksSemester = 0;
            $bobotSemester = 0;

            $detail = $nilaiList->map(function ($n) use ($bobot, &$sksSemester, &$bobotSemester, &$totalBobot, &$totalSksKumulatif) {
                $sks = $n->jadwal?->mataKuliah?->sks ?? 0;
                $nilaiBobot = $bobot[$n->nilai_huruf] ?? 0;
                $sksSemester += $sks;
                $bobotSemester += $nilaiBobot * $sks;
                $totalSksKumulatif += $sks;
                $totalBobot += $nilaiBobot * $sks;

                return $n;
            });

            $ipSemester = $sksSemester > 0 ? round($bobotSemester / $sksSemester, 2) : 0;

            return (object) [
                'tahunAkademik' => $ta,
                'nilai' => $detail,
                'sks' => $sksSemester,
                'ip' => $ipSemester,
            ];
        });

        $ipk = $totalSksKumulatif > 0 ? round($totalBobot / $totalSksKumulatif, 2) : 0;
        $totalSksAll = $totalSksKumulatif;

        return view('mahasiswa.khs.index', compact('khsPerTa', 'ipk', 'totalSksAll'));
    }
}
