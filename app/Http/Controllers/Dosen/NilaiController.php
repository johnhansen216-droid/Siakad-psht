<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\DetailKrs;
use App\Models\Jadwal;
use App\Models\Nilai;
use Illuminate\Http\Request;

class NilaiController extends Controller
{
    public function index()
    {
        $dosen = auth()->user()->dosen;

        $jadwalList = Jadwal::with('mataKuliah', 'tahunAkademik')
            ->where('dosen_id', $dosen->id)
            ->orderBy('hari')
            ->orderBy('jam_mulai')
            ->get();

        return view('dosen.nilai.index', compact('jadwalList'));
    }

    public function show(Jadwal $jadwal)
    {
        $dosen = auth()->user()->dosen;

        if ($jadwal->dosen_id !== $dosen->id) {
            abort(403);
        }

        $mahasiswaList = DetailKrs::with([
            'krs.mahasiswa.user',
            'krs.mahasiswa.programStudi',
            'jadwal.mataKuliah',
        ])
            ->whereHas('krs', fn ($q) => $q->where('status', 'Disetujui'))
            ->where('jadwal_id', $jadwal->id)
            ->get()
            ->map(function ($detail) {
                $nilai = Nilai::firstOrCreate(
                    [
                        'mahasiswa_id' => $detail->krs->mahasiswa_id,
                        'jadwal_id' => $detail->jadwal_id,
                    ],
                    [
                        'tugas' => 0,
                        'uts' => 0,
                        'uas' => 0,
                        'nilai_akhir' => 0,
                        'nilai_huruf' => 'E',
                    ]
                );

                $detail->nilai = $nilai;

                return $detail;
            });

        return view('dosen.nilai.show', compact('jadwal', 'mahasiswaList'));
    }

    public function update(Request $request, Jadwal $jadwal)
    {
        $dosen = auth()->user()->dosen;

        if ($jadwal->dosen_id !== $dosen->id) {
            abort(403);
        }

        $request->validate([
            'nilai.*.tugas' => 'required|numeric|min:0|max:100',
            'nilai.*.uts' => 'required|numeric|min:0|max:100',
            'nilai.*.uas' => 'required|numeric|min:0|max:100',
        ]);

        foreach ($request->nilai as $mahasiswaId => $komponen) {
            $nilaiAkhir = round(
                ($komponen['tugas'] * 0.2) + ($komponen['uts'] * 0.35) + ($komponen['uas'] * 0.45),
                2
            );

            $nilaiHuruf = $this->konversiNilai($nilaiAkhir);

            Nilai::updateOrCreate(
                [
                    'mahasiswa_id' => $mahasiswaId,
                    'jadwal_id' => $jadwal->id,
                ],
                [
                    'tugas' => $komponen['tugas'],
                    'uts' => $komponen['uts'],
                    'uas' => $komponen['uas'],
                    'nilai_akhir' => $nilaiAkhir,
                    'nilai_huruf' => $nilaiHuruf,
                ]
            );
        }

        return back()->with('success', 'Nilai berhasil disimpan.');
    }

    private function konversiNilai($nilai): string
    {
        if ($nilai >= 85) {
            return 'A';
        }
        if ($nilai >= 80) {
            return 'AB';
        }
        if ($nilai >= 75) {
            return 'B';
        }
        if ($nilai >= 70) {
            return 'BC';
        }
        if ($nilai >= 65) {
            return 'C';
        }
        if ($nilai >= 60) {
            return 'CD';
        }
        if ($nilai >= 50) {
            return 'D';
        }

        return 'E';
    }
}
