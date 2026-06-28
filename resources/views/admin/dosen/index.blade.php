@extends('layouts.app')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-3xl font-bold">Dosen</h1>
    <a href="{{ route('admin.dosen.create') }}"
       class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
        + Tambah Dosen
    </a>
</div>

@if(session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">{{ session('success') }}</div>
@endif

<form method="GET" class="mb-4 flex gap-2">
    <input type="text" name="search" placeholder="Cari dosen..." value="{{ $search }}"
           class="border rounded-lg px-4 py-2 w-64">
    <button type="submit" class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700">Cari</button>
</form>

<div class="bg-white rounded-xl shadow overflow-hidden">
    <table class="w-full">
        <thead class="bg-slate-900 text-white">
            <tr>
                <th class="text-left px-6 py-3">NIDN</th>
                <th class="text-left px-6 py-3">Nama</th>
                <th class="text-center px-6 py-3">L/P</th>
                <th class="text-left px-6 py-3">No. HP</th>
                <th class="text-left px-6 py-3">Akun</th>
                <th class="text-center px-6 py-3">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($dosen as $d)
            <tr class="border-t hover:bg-gray-50">
                <td class="px-6 py-4 font-mono">{{ $d->nidn }}</td>
                <td class="px-6 py-4">{{ $d->nama }}</td>
                <td class="px-6 py-4 text-center">{{ $d->jenis_kelamin }}</td>
                <td class="px-6 py-4">{{ $d->no_hp ?? '-' }}</td>
                <td class="px-6 py-4">{{ $d->user?->username ?? '-' }}</td>
                <td class="px-6 py-4 text-center">
                    <a href="{{ route('admin.dosen.edit', $d) }}" class="text-blue-600 hover:underline mr-3">Edit</a>
                    <form action="{{ route('admin.dosen.destroy', $d) }}" method="POST" class="inline"
                          onsubmit="return confirm('Hapus data dosen ini?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" class="text-center px-6 py-10 text-gray-500">Belum ada data dosen.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $dosen->links() }}</div>
@endsection
