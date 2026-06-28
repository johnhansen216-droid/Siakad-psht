<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\DetailKrs;
use App\Models\Krs;
use App\Models\Nilai;
use App\Models\TahunAkademik;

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

        $nilai = Nilai::with('jadwal.mataKuliah', 'jadwal.tahunAkademik')
            ->where('mahasiswa_id', $mahasiswa->id)
            ->get();

        $ipk = 0;
        $totalBobot = 0;
        $totalSksNilai = 0;
        $bobot = ['A' => 4, 'AB' => 3.5, 'B' => 3, 'BC' => 2.5, 'C' => 2, 'CD' => 1.5, 'D' => 1, 'E' => 0];

        if ($nilai->isNotEmpty()) {
            foreach ($nilai as $n) {
                $sks = $n->jadwal?->mataKuliah?->sks ?? 0;
                $totalBobot += ($bobot[$n->nilai_huruf] ?? 0) * $sks;
                $totalSksNilai += $sks;
            }
            $ipk = $totalSksNilai > 0 ? round($totalBobot / $totalSksNilai, 2) : 0;
        }

        $ipPerSemester = Nilai::with('jadwal.tahunAkademik')
            ->where('mahasiswa_id', $mahasiswa->id)
            ->get()
            ->groupBy(fn ($n) => $n->jadwal?->tahun_akademik_id)
            ->map(function ($nilaiList, $taId) use ($bobot) {
                $ta = TahunAkademik::find($taId);
                $semBobot = 0;
                $semSks = 0;
                foreach ($nilaiList as $n) {
                    $sks = $n->jadwal?->mataKuliah?->sks ?? 0;
                    $semBobot += ($bobot[$n->nilai_huruf] ?? 0) * $sks;
                    $semSks += $sks;
                }
                $ip = $semSks > 0 ? round($semBobot / $semSks, 2) : 0;

                return [
                    'label' => $ta ? $ta->tahun.' '.$ta->semester : 'TA #'.$taId,
                    'ip' => $ip,
                ];
            })->values();

        $distribusiNilai = $nilai->groupBy('nilai_huruf')
            ->map(fn ($items, $huruf) => ['label' => $huruf, 'count' => $items->count()])
            ->values();

        $jadwalSemester = collect();
        if ($krsAktif) {
            $jadwalSemester = DetailKrs::with('jadwal.mataKuliah', 'jadwal.dosen')
                ->where('krs_id', $krsAktif->id)
                ->get()
                ->map(fn ($d) => $d->jadwal)
                ->filter();
        }

        return view('mahasiswa.dashboard', compact(
            'totalSks', 'totalMatkul', 'statusKrs', 'ipk',
            'ipPerSemester', 'distribusiNilai', 'jadwalSemester',
        ));
    }
}
