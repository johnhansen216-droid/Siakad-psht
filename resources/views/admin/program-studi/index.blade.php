@extends('layouts.app')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-3xl font-bold">Program Studi</h1>
    <a href="{{ route('admin.program-studi.create') }}"
       class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
        + Tambah Prodi
    </a>
</div>

@if(session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">{{ session('success') }}</div>
@endif

<form method="GET" class="mb-4 flex gap-2">
    <input type="text" name="search" placeholder="Cari prodi..." value="{{ $search }}"
           class="border rounded-lg px-4 py-2 w-64">
    <button type="submit" class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700">Cari</button>
</form>

<div class="bg-white rounded-xl shadow overflow-hidden">
    <table class="w-full">
        <thead class="bg-slate-900 text-white">
            <tr>
                <th class="text-left px-6 py-3">Kode</th>
                <th class="text-left px-6 py-3">Nama Prodi</th>
                <th class="text-left px-6 py-3">Fakultas</th>
                <th class="text-center px-6 py-3">Jenjang</th>
                <th class="text-center px-6 py-3">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($programStudi as $p)
            <tr class="border-t hover:bg-gray-50">
                <td class="px-6 py-4 font-mono">{{ $p->kode }}</td>
                <td class="px-6 py-4">{{ $p->nama }}</td>
                <td class="px-6 py-4">{{ $p->fakultas?->nama }}</td>
                <td class="px-6 py-4 text-center">{{ $p->jenjang }}</td>
                <td class="px-6 py-4 text-center">
                    <a href="{{ route('admin.program-studi.edit', $p) }}" class="text-blue-600 hover:underline mr-3">Edit</a>
                    <form action="{{ route('admin.program-studi.destroy', $p) }}" method="POST" class="inline"
                          onsubmit="return confirm('Hapus prodi ini?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="5" class="text-center px-6 py-10 text-gray-500">Belum ada data program studi.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $programStudi->links() }}</div>
@endsection
