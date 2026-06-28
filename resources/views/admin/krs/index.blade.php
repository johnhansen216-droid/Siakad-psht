@extends('layouts.app')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-3xl font-bold">Persetujuan KRS</h1>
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
                <th class="text-left px-6 py-3">Mahasiswa</th>
                <th class="text-left px-6 py-3">NIM</th>
                <th class="text-left px-6 py-3">Tahun Akademik</th>
                <th class="text-left px-6 py-3">Tanggal</th>
                <th class="text-center px-6 py-3">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($krsList as $krs)
            <tr class="border-t hover:bg-gray-50">
                <td class="px-6 py-4">{{ $krs->mahasiswa?->nama ?? '-' }}</td>
                <td class="px-6 py-4 font-mono">{{ $krs->mahasiswa?->nim ?? '-' }}</td>
                <td class="px-6 py-4">{{ $krs->tahunAkademik?->tahun }} {{ $krs->tahunAkademik?->semester }}</td>
                <td class="px-6 py-4">{{ $krs->tanggal_pengisian ? \Carbon\Carbon::parse($krs->tanggal_pengisian)->format('d/m/Y') : '-' }}</td>
                <td class="px-6 py-4 text-center">
                    <a href="{{ route('admin.krs.show', $krs) }}" class="bg-blue-600 text-white px-3 py-1 rounded text-sm hover:bg-blue-700">Detail</a>
                </td>
            </tr>
            @empty
            <tr><td colspan="5" class="text-center px-6 py-10 text-gray-500">Tidak ada KRS yang menunggu persetujuan.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $krsList->links() }}</div>
@endsection
