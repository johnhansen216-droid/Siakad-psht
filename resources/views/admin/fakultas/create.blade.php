@extends('layouts.app')

@section('content')
<div class="mb-6">
    <h1 class="text-3xl font-bold">Tambah Fakultas</h1>
</div>

<div class="bg-white rounded-xl shadow p-6 max-w-lg">
    <form action="{{ route('admin.fakultas.store') }}" method="POST">
        @csrf

        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Kode Fakultas</label>
            <input type="text" name="kode" value="{{ old('kode') }}"
                   class="border rounded-lg px-4 py-2 w-full" maxlength="10">
            @error('kode') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Nama Fakultas</label>
            <input type="text" name="nama" value="{{ old('nama') }}"
                   class="border rounded-lg px-4 py-2 w-full" maxlength="100">
            @error('nama') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="flex gap-3">
            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">Simpan</button>
            <a href="{{ route('admin.fakultas.index') }}" class="bg-gray-400 text-white px-6 py-2 rounded-lg hover:bg-gray-500">Batal</a>
        </div>
    </form>
</div>
@endsection
