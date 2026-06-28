<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\DetailKrs;
use App\Models\Jadwal;
use App\Models\Presensi;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PresensiController extends Controller
{
    public function index()
    {
        $dosen = auth()->user()->dosen;

        $jadwalList = Jadwal::with('mataKuliah', 'tahunAkademik')
            ->where('dosen_id', $dosen->id)
            ->orderBy('hari')
            ->orderBy('jam_mulai')
            ->get();

        return view('dosen.presensi.index', compact('jadwalList'));
    }

    public function show(Jadwal $jadwal, Request $request)
    {
        $dosen = auth()->user()->dosen;

        if ($jadwal->dosen_id !== $dosen->id) {
            abort(403);
        }

        $tanggal = $request->tanggal ? Carbon::parse($request->tanggal) : Carbon::today();

        $presensiList = DetailKrs::with(['krs.mahasiswa.user'])
            ->whereHas('krs', fn ($q) => $q->where('status', 'Disetujui'))
            ->where('jadwal_id', $jadwal->id)
            ->get()
            ->map(function ($detail) use ($jadwal, $tanggal) {
                $presensi = Presensi::firstOrCreate(
                    [
                        'mahasiswa_id' => $detail->krs->mahasiswa_id,
                        'jadwal_id' => $jadwal->id,
                        'tanggal' => $tanggal->toDateString(),
                    ],
                    ['status' => 'Alpha']
                );

                $detail->presensi = $presensi;

                return $detail;
            });

        $riwayatPresensi = Presensi::where('jadwal_id', $jadwal->id)
            ->selectRaw('tanggal, COUNT(*) as total, SUM(CASE WHEN status = "Hadir" THEN 1 ELSE 0 END) as hadir')
            ->groupBy('tanggal')
            ->orderBy('tanggal', 'desc')
            ->get();

        return view('dosen.presensi.show', compact('jadwal', 'tanggal', 'presensiList', 'riwayatPresensi'));
    }

    public function update(Request $request, Jadwal $jadwal)
    {
        $dosen = auth()->user()->dosen;

        if ($jadwal->dosen_id !== $dosen->id) {
            abort(403);
        }

        $request->validate([
            'tanggal' => 'required|date',
            'presensi.*' => 'required|in:Hadir,Izin,Sakit,Alpha',
        ]);

        foreach ($request->presensi as $mahasiswaId => $status) {
            Presensi::updateOrCreate(
                [
                    'mahasiswa_id' => $mahasiswaId,
                    'jadwal_id' => $jadwal->id,
                    'tanggal' => $request->tanggal,
                ],
                ['status' => $status]
            );
        }

        return back()->with('success', 'Presensi berhasil disimpan.');
    }
}
