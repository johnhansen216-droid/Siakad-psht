<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreJadwalRequest;
use App\Models\Dosen;
use App\Models\Jadwal;
use App\Models\MataKuliah;
use App\Models\TahunAkademik;
use Illuminate\Http\Request;

class JadwalController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $jadwal = Jadwal::with(['mataKuliah', 'dosen', 'tahunAkademik'])
            ->when($search, function ($query) use ($search) {
                $query->where('kelas', 'like', "%{$search}%")
                    ->orWhereHas('mataKuliah', fn ($q) => $q->where('nama', 'like', "%{$search}%"))
                    ->orWhereHas('dosen', fn ($q) => $q->where('nama', 'like', "%{$search}%"));
            })
            ->orderBy('hari')
            ->orderBy('jam_mulai')
            ->paginate(10);

        return view('admin.jadwal.index', compact('jadwal', 'search'));
    }

    public function create()
    {
        $mataKuliah = MataKuliah::with('programStudi')->orderBy('nama')->get();
        $dosen = Dosen::orderBy('nama')->get();
        $tahunAkademik = TahunAkademik::orderBy('tahun', 'desc')->get();

        return view('admin.jadwal.create', compact('mataKuliah', 'dosen', 'tahunAkademik'));
    }

    public function store(StoreJadwalRequest $request)
    {
        Jadwal::create($request->validated());

        return redirect()
            ->route('admin.jadwal.index')
            ->with('success', 'Jadwal berhasil ditambahkan.');
    }

    public function edit(Jadwal $jadwal)
    {
        $mataKuliah = MataKuliah::with('programStudi')->orderBy('nama')->get();
        $dosen = Dosen::orderBy('nama')->get();
        $tahunAkademik = TahunAkademik::orderBy('tahun', 'desc')->get();

        return view('admin.jadwal.edit', compact('jadwal', 'mataKuliah', 'dosen', 'tahunAkademik'));
    }

    public function update(StoreJadwalRequest $request, Jadwal $jadwal)
    {
        $jadwal->update($request->validated());

        return redirect()
            ->route('admin.jadwal.index')
            ->with('success', 'Jadwal berhasil diupdate.');
    }

    public function destroy(Jadwal $jadwal)
    {
        $jadwal->delete();

        return redirect()
            ->route('admin.jadwal.index')
            ->with('success', 'Jadwal berhasil dihapus.');
    }
}
