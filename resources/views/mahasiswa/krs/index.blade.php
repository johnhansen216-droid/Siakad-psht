@extends('layouts.app')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-3xl font-bold">Kartu Rencana Studi (KRS)</h1>
    <a href="{{ route('mahasiswa.krs.create') }}"
       class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
        + Buat KRS Baru
    </a>
</div>

@if(session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">{{ session('error') }}</div>
@endif

<div class="bg-white rounded-xl shadow overflow-hidden">
    <table class="w-full">
        <thead class="bg-slate-900 text-white">
            <tr>
                <th class="text-left px-6 py-3">Tahun Akademik</th>
                <th class="text-left px-6 py-3">Tanggal</th>
                <th class="text-center px-6 py-3">Status</th>
                <th class="text-center px-6 py-3">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($krsList as $krs)
            <tr class="border-t hover:bg-gray-50">
                <td class="px-6 py-4">{{ $krs->tahunAkademik?->tahun }} {{ $krs->tahunAkademik?->semester }}</td>
                <td class="px-6 py-4">{{ $krs->tanggal_pengisian ? \Carbon\Carbon::parse($krs->tanggal_pengisian)->format('d/m/Y') : '-' }}</td>
                <td class="px-6 py-4 text-center">
                    @if($krs->status == 'Draft')
                        <span class="bg-yellow-100 text-yellow-700 px-2 py-1 rounded text-sm">Draft</span>
                    @elseif($krs->status == 'Menunggu')
                        <span class="bg-blue-100 text-blue-700 px-2 py-1 rounded text-sm">Menunggu</span>
                    @elseif($krs->status == 'Disetujui')
                        <span class="bg-green-100 text-green-700 px-2 py-1 rounded text-sm">Disetujui</span>
                    @else
                        <span class="bg-red-100 text-red-700 px-2 py-1 rounded text-sm">Ditolak</span>
                    @endif
                </td>
                <td class="px-6 py-4 text-center">
                    <a href="{{ route('mahasiswa.krs.show', $krs) }}" class="text-blue-600 hover:underline">Detail</a>
                </td>
            </tr>
            @empty
            <tr><td colspan="4" class="text-center px-6 py-10 text-gray-500">Belum ada KRS. Klik "Buat KRS Baru" untuk memulai.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
