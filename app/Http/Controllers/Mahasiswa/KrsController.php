<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\DetailKrs;
use App\Models\Jadwal;
use App\Models\Krs;
use App\Models\TahunAkademik;
use Illuminate\Http\Request;

class KrsController extends Controller
{
    public function index()
    {
        $mahasiswa = auth()->user()->mahasiswa;

        $krsList = Krs::with('tahunAkademik')
            ->where('mahasiswa_id', $mahasiswa->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('mahasiswa.krs.index', compact('krsList'));
    }

    public function create()
    {
        $mahasiswa = auth()->user()->mahasiswa;

        $tahunAkademikAktif = TahunAkademik::where('status', 'Aktif')->first();

        if (! $tahunAkademikAktif) {
            return redirect()
                ->route('mahasiswa.krs.index')
                ->with('error', 'Belum ada tahun akademik yang aktif.');
        }

        $exists = Krs::where('mahasiswa_id', $mahasiswa->id)
            ->where('tahun_akademik_id', $tahunAkademikAktif->id)
            ->exists();

        if ($exists) {
            return redirect()
                ->route('mahasiswa.krs.index')
                ->with('error', 'Anda sudah memiliki KRS untuk tahun akademik ini.');
        }

        $krs = Krs::create([
            'mahasiswa_id' => $mahasiswa->id,
            'tahun_akademik_id' => $tahunAkademikAktif->id,
            'tanggal_pengisian' => now()->toDateString(),
            'status' => 'Draft',
        ]);

        return redirect()
            ->route('mahasiswa.krs.show', $krs)
            ->with('success', 'KRS baru berhasil dibuat.');
    }

    public function show(Krs $krs)
    {
        $mahasiswa = auth()->user()->mahasiswa;

        if ($krs->mahasiswa_id !== $mahasiswa->id) {
            abort(403);
        }

        $detailKrs = DetailKrs::with('jadwal.mataKuliah', 'jadwal.dosen')
            ->where('krs_id', $krs->id)
            ->get();

        $totalSks = $detailKrs->sum(fn ($d) => $d->jadwal?->mataKuliah?->sks ?? 0);

        $jadwalTersedia = Jadwal::with(['mataKuliah', 'dosen', 'tahunAkademik'])
            ->where('tahun_akademik_id', $krs->tahun_akademik_id)
            ->whereDoesntHave('detailKrs', fn ($q) => $q->where('krs_id', $krs->id))
            ->orderBy('hari')
            ->orderBy('jam_mulai')
            ->get();

        return view('mahasiswa.krs.show', compact('krs', 'detailKrs', 'totalSks', 'jadwalTersedia'));
    }

    public function addJadwal(Request $request, Krs $krs)
    {
        $mahasiswa = auth()->user()->mahasiswa;

        if ($krs->mahasiswa_id !== $mahasiswa->id || $krs->status !== 'Draft') {
            abort(403);
        }

        $request->validate([
            'jadwal_id' => 'required|exists:jadwal,id',
        ]);

        $exists = DetailKrs::where('krs_id', $krs->id)
            ->where('jadwal_id', $request->jadwal_id)
            ->exists();

        if ($exists) {
            return back()->with('error', 'Jadwal sudah ditambahkan.');
        }

        DetailKrs::create([
            'krs_id' => $krs->id,
            'jadwal_id' => $request->jadwal_id,
        ]);

        return back()->with('success', 'Mata kuliah berhasil ditambahkan.');
    }

    public function removeJadwal(Krs $krs, DetailKrs $detail)
    {
        $mahasiswa = auth()->user()->mahasiswa;

        if ($krs->mahasiswa_id !== $mahasiswa->id || $krs->status !== 'Draft') {
            abort(403);
        }

        if ($detail->krs_id !== $krs->id) {
            abort(404);
        }

        $detail->delete();

        return back()->with('success', 'Mata kuliah berhasil dihapus dari KRS.');
    }

    public function submit(Krs $krs)
    {
        $mahasiswa = auth()->user()->mahasiswa;

        if ($krs->mahasiswa_id !== $mahasiswa->id || $krs->status !== 'Draft') {
            abort(403);
        }

        $detailCount = DetailKrs::where('krs_id', $krs->id)->count();

        if ($detailCount === 0) {
            return back()->with('error', 'KRS minimal berisi 1 mata kuliah.');
        }

        $krs->update([
            'status' => 'Menunggu',
            'tanggal_pengisian' => now()->toDateString(),
        ]);

        return redirect()
            ->route('mahasiswa.krs.index')
            ->with('success', 'KRS berhasil dikirim, menunggu persetujuan.');
    }
}
