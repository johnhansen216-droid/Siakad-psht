@extends('layouts.app')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-3xl font-bold">Input Nilai</h1>
</div>

@if(session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">{{ session('success') }}</div>
@endif

<div class="bg-white rounded-xl shadow overflow-hidden">
    <table class="w-full">
        <thead class="bg-slate-900 text-white">
            <tr>
                <th class="text-left px-6 py-3">Mata Kuliah</th>
                <th class="text-center px-6 py-3">Kelas</th>
                <th class="text-center px-6 py-3">Jadwal</th>
                <th class="text-left px-6 py-3">Tahun Akademik</th>
                <th class="text-center px-6 py-3">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($jadwalList as $j)
            <tr class="border-t hover:bg-gray-50">
                <td class="px-6 py-4">{{ $j->mataKuliah?->nama ?? '-' }}</td>
                <td class="px-6 py-4 text-center">{{ $j->kelas }}</td>
                <td class="px-6 py-4 text-center">{{ $j->hari }} {{ substr($j->jam_mulai, 0, 5) }}-{{ substr($j->jam_selesai, 0, 5) }}</td>
                <td class="px-6 py-4">{{ $j->tahunAkademik?->tahun }} {{ $j->tahunAkademik?->semester }}</td>
                <td class="px-6 py-4 text-center">
                    <a href="{{ route('dosen.nilai.show', $j) }}" class="bg-blue-600 text-white px-3 py-1 rounded text-sm hover:bg-blue-700">Input Nilai</a>
                </td>
            </tr>
            @empty
            <tr><td colspan="5" class="text-center px-6 py-10 text-gray-500">Belum ada jadwal mengajar.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
