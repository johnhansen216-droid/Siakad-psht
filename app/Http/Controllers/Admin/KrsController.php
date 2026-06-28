<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Krs;

class KrsController extends Controller
{
    public function index()
    {
        $krsList = Krs::with(['mahasiswa.user', 'tahunAkademik'])
            ->where('status', 'Menunggu')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('admin.krs.index', compact('krsList'));
    }

    public function show(Krs $krs)
    {
        $krs->load(['mahasiswa.user', 'mahasiswa.programStudi', 'tahunAkademik', 'detailKrs.jadwal.mataKuliah', 'detailKrs.jadwal.dosen']);

        return view('admin.krs.show', compact('krs'));
    }

    public function approve(Krs $krs)
    {
        if ($krs->status !== 'Menunggu') {
            return back()->with('error', 'KRS sudah diproses.');
        }

        $krs->update(['status' => 'Disetujui']);

        return redirect()
            ->route('admin.krs.index')
            ->with('success', 'KRS berhasil disetujui.');
    }

    public function reject(Krs $krs)
    {
        if ($krs->status !== 'Menunggu') {
            return back()->with('error', 'KRS sudah diproses.');
        }

        $krs->update(['status' => 'Ditolak']);

        return redirect()
            ->route('admin.krs.index')
            ->with('success', 'KRS ditolak.');
    }
}
