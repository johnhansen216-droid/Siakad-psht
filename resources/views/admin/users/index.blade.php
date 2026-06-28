@extends('layouts.app')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-3xl font-bold">User</h1>
    <a href="{{ route('admin.users.create') }}"
       class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
        + Tambah User
    </a>
</div>

@if(session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">{{ session('success') }}</div>
@endif

<form method="GET" class="mb-4 flex gap-2">
    <input type="text" name="search" placeholder="Cari user..." value="{{ $search }}"
           class="border rounded-lg px-4 py-2 w-64">
    <button type="submit" class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700">Cari</button>
</form>

<div class="bg-white rounded-xl shadow overflow-hidden">
    <table class="w-full">
        <thead class="bg-slate-900 text-white">
            <tr>
                <th class="text-left px-6 py-3">Username</th>
                <th class="text-left px-6 py-3">Nama</th>
                <th class="text-left px-6 py-3">Email</th>
                <th class="text-center px-6 py-3">Role</th>
                <th class="text-center px-6 py-3">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($users as $user)
            <tr class="border-t hover:bg-gray-50">
                <td class="px-6 py-4 font-mono">{{ $user->username }}</td>
                <td class="px-6 py-4">{{ $user->name }}</td>
                <td class="px-6 py-4">{{ $user->email }}</td>
                <td class="px-6 py-4 text-center">
                    <span class="px-2 py-1 rounded text-sm
                        @if($user->role == 'admin') bg-red-100 text-red-700
                        @elseif($user->role == 'dosen') bg-blue-100 text-blue-700
                        @else bg-green-100 text-green-700 @endif">
                        {{ $user->role }}
                    </span>
                </td>
                <td class="px-6 py-4 text-center">
                    <a href="{{ route('admin.users.edit', $user) }}" class="text-blue-600 hover:underline mr-3">Edit</a>
                    <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="inline"
                          onsubmit="return confirm('Hapus user ini?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="5" class="text-center px-6 py-10 text-gray-500">Belum ada data user.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $users->links() }}</div>
@endsection
