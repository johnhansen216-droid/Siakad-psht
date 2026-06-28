@extends('layouts.app')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-3xl font-bold">Kartu Hasil Studi (KHS)</h1>
    <div class="text-right">
        <p class="text-lg"><strong>IPK: {{ number_format($ipk, 2) }}</strong></p>
        <p class="text-sm text-gray-500">Total SKS: {{ $totalSksAll }}</p>
    </div>
</div>

@forelse($khsPerTa as $khs)
<div class="bg-white rounded-xl shadow overflow-hidden mb-6">
    <div class="bg-slate-900 text-white px-6 py-3 flex items-center justify-between">
        <span class="font-semibold">{{ $khs->tahunAkademik->tahun }} {{ $khs->tahunAkademik->semester }}</span>
        <span>IP: {{ number_format($khs->ip, 2) }} | SKS: {{ $khs->sks }}</span>
    </div>
    <table class="w-full">
        <thead>
            <tr class="border-b bg-gray-50">
                <th class="text-left px-4 py-2">Kode</th>
                <th class="text-left px-4 py-2">Mata Kuliah</th>
                <th class="text-center px-4 py-2">SKS</th>
                <th class="text-center px-4 py-2">Tugas</th>
                <th class="text-center px-4 py-2">UTS</th>
                <th class="text-center px-4 py-2">UAS</th>
                <th class="text-center px-4 py-2">Akhir</th>
                <th class="text-center px-4 py-2">Huruf</th>
            </tr>
        </thead>
        <tbody>
            @foreach($khs->nilai as $n)
            <tr class="border-t hover:bg-gray-50">
                <td class="px-4 py-2 font-mono text-sm">{{ $n->jadwal?->mataKuliah?->kode ?? '-' }}</td>
                <td class="px-4 py-2">{{ $n->jadwal?->mataKuliah?->nama ?? '-' }}</td>
                <td class="px-4 py-2 text-center">{{ $n->jadwal?->mataKuliah?->sks ?? 0 }}</td>
                <td class="px-4 py-2 text-center">{{ $n->tugas }}</td>
                <td class="px-4 py-2 text-center">{{ $n->uts }}</td>
                <td class="px-4 py-2 text-center">{{ $n->uas }}</td>
                <td class="px-4 py-2 text-center font-semibold">{{ $n->nilai_akhir }}</td>
                <td class="px-4 py-2 text-center font-bold">{{ $n->nilai_huruf }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@empty
<div class="bg-white rounded-xl shadow p-10 text-center text-gray-500">
    Belum ada nilai yang tercatat.
</div>
@endforelse
@endsection
