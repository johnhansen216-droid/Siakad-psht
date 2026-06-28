@extends('layouts.app')

@section('content')
<div class="mb-6"><h1 class="text-3xl font-bold">Tambah Tahun Akademik</h1></div>

<div class="bg-white rounded-xl shadow p-6 max-w-lg">
    <form action="{{ route('admin.tahun-akademik.store') }}" method="POST">
        @csrf

        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Tahun</label>
            <input type="text" name="tahun" value="{{ old('tahun') }}" class="border rounded-lg px-4 py-2 w-full" placeholder="Contoh: 2025/2026" maxlength="20">
            @error('tahun') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Semester</label>
            <select name="semester" class="border rounded-lg px-4 py-2 w-full">
                <option value="">-- Pilih --</option>
                <option value="Ganjil" {{ old('semester') == 'Ganjil' ? 'selected' : '' }}>Ganjil</option>
                <option value="Genap" {{ old('semester') == 'Genap' ? 'selected' : '' }}>Genap</option>
            </select>
            @error('semester') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Status</label>
            <select name="status" class="border rounded-lg px-4 py-2 w-full">
                <option value="Tidak Aktif" {{ old('status') == 'Tidak Aktif' ? 'selected' : '' }}>Tidak Aktif</option>
                <option value="Aktif" {{ old('status') == 'Aktif' ? 'selected' : '' }}>Aktif</option>
            </select>
            @error('status') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="flex gap-3">
            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">Simpan</button>
            <a href="{{ route('admin.tahun-akademik.index') }}" class="bg-gray-400 text-white px-6 py-2 rounded-lg hover:bg-gray-500">Batal</a>
        </div>
    </form>
</div>
@endsection
