<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dosen;
use App\Models\Krs;
use App\Models\Mahasiswa;
use App\Models\MataKuliah;
use App\Models\ProgramStudi;

class DashboardController extends Controller
{
    public function index()
    {
        $totalMahasiswa = Mahasiswa::count();
        $totalDosen = Dosen::count();
        $totalMataKuliah = MataKuliah::count();
        $totalProgramStudi = ProgramStudi::count();

        $mahasiswaPerProdi = ProgramStudi::withCount('mahasiswa')
            ->orderBy('nama')
            ->get()
            ->map(fn ($p) => ['label' => $p->kode, 'count' => $p->mahasiswa_count]);

        $matkulPerProdi = ProgramStudi::withCount('mataKuliah')
            ->orderBy('nama')
            ->get()
            ->map(fn ($p) => ['label' => $p->kode, 'count' => $p->mata_kuliah_count]);

        $krsStatus = Krs::selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status');

        $mahasiswaPerAngkatan = Mahasiswa::selectRaw('angkatan, COUNT(*) as count')
            ->groupBy('angkatan')
            ->orderBy('angkatan')
            ->pluck('count', 'angkatan');

        return view('admin.dashboard', compact(
            'totalMahasiswa',
            'totalDosen',
            'totalMataKuliah',
            'totalProgramStudi',
            'mahasiswaPerProdi',
            'matkulPerProdi',
            'krsStatus',
            'mahasiswaPerAngkatan',
        ));
    }
}
