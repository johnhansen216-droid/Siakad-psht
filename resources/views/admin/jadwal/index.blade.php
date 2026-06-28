@extends('layouts.app')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-3xl font-bold">Jadwal Kuliah</h1>
    <a href="{{ route('admin.jadwal.create') }}"
       class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
        + Tambah Jadwal
    </a>
</div>

@if(session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">{{ session('success') }}</div>
@endif

<form method="GET" class="mb-4 flex gap-2">
    <input type="text" name="search" placeholder="Cari jadwal..." value="{{ $search }}"
           class="border rounded-lg px-4 py-2 w-64">
    <button type="submit" class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700">Cari</button>
</form>

<div class="bg-white rounded-xl shadow overflow-hidden">
    <table class="w-full">
        <thead class="bg-slate-900 text-white">
            <tr>
                <th class="text-left px-6 py-3">Mata Kuliah</th>
                <th class="text-left px-6 py-3">Dosen</th>
                <th class="text-center px-6 py-3">Kelas</th>
                <th class="text-center px-6 py-3">Hari</th>
                <th class="text-center px-6 py-3">Jam</th>
                <th class="text-left px-6 py-3">TA</th>
                <th class="text-center px-6 py-3">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($jadwal as $j)
            <tr class="border-t hover:bg-gray-50">
                <td class="px-6 py-4">{{ $j->mataKuliah?->nama ?? '-' }}</td>
                <td class="px-6 py-4">{{ $j->dosen?->nama ?? '-' }}</td>
                <td class="px-6 py-4 text-center">{{ $j->kelas }}</td>
                <td class="px-6 py-4 text-center">{{ $j->hari }}</td>
                <td class="px-6 py-4 text-center font-mono">{{ substr($j->jam_mulai, 0, 5) }} - {{ substr($j->jam_selesai, 0, 5) }}</td>
                <td class="px-6 py-4">{{ $j->tahunAkademik?->tahun }} {{ $j->tahunAkademik?->semester }}</td>
                <td class="px-6 py-4 text-center">
                    <a href="{{ route('admin.jadwal.edit', $j) }}" class="text-blue-600 hover:underline mr-3">Edit</a>
                    <form action="{{ route('admin.jadwal.destroy', $j) }}" method="POST" class="inline"
                          onsubmit="return confirm('Hapus jadwal ini?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="7" class="text-center px-6 py-10 text-gray-500">Belum ada data jadwal.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $jadwal->links() }}</div>
@endsection
