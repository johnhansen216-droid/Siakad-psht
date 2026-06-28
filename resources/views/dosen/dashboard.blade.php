@extends('layouts.app')

@section('content')
<h1 class="text-3xl font-bold mb-6">Dashboard Dosen</h1>

<div class="grid grid-cols-3 gap-6 mb-6">
    <div class="bg-white rounded-xl shadow p-6">
        <h3 class="text-gray-500">Jadwal Mengajar</h3>
        <p class="text-3xl font-bold mt-2">{{ $totalJadwal }}</p>
    </div>
    <div class="bg-white rounded-xl shadow p-6">
        <h3 class="text-gray-500">Total Mahasiswa</h3>
        <p class="text-3xl font-bold mt-2">{{ $totalMahasiswa }}</p>
    </div>
    <div class="bg-white rounded-xl shadow p-6">
        <h3 class="text-gray-500">Nilai Belum Diinput</h3>
        <p class="text-3xl font-bold mt-2">{{ $belumDinilai }}</p>
    </div>
</div>

<div class="bg-white rounded-xl shadow p-6">
    <h2 class="text-xl font-semibold mb-4">Jadwal Hari Ini</h2>
    @forelse($jadwalHariIni as $j)
        <div class="border rounded-lg p-4 mb-3 hover:bg-gray-50">
            <div class="flex items-center justify-between">
                <div>
                    <p class="font-medium">{{ $j->mataKuliah?->nama ?? '-' }}</p>
                    <p class="text-sm text-gray-500">Kelas {{ $j->kelas }} | {{ substr($j->jam_mulai, 0, 5) }} - {{ substr($j->jam_selesai, 0, 5) }}</p>
                </div>
            </div>
        </div>
    @empty
        <p class="text-gray-500 text-center py-6">Tidak ada jadwal hari ini.</p>
    @endforelse
</div>
@endsection
