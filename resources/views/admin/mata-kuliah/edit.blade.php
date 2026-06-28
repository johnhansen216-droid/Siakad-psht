@extends('layouts.app')

@section('content')
<div class="mb-6"><h1 class="text-3xl font-bold">Edit Mata Kuliah</h1></div>

<div class="bg-white rounded-xl shadow p-6 max-w-lg">
    <form action="{{ route('admin.mata-kuliah.update', $mataKuliah) }}" method="POST">
        @csrf @method('PUT')

        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Program Studi</label>
            <select name="program_studi_id" class="border rounded-lg px-4 py-2 w-full">
                <option value="">-- Pilih Prodi --</option>
                @foreach($programStudi as $p)
                    <option value="{{ $p->id }}" {{ old('program_studi_id', $mataKuliah->program_studi_id) == $p->id ? 'selected' : '' }}>{{ $p->kode }} - {{ $p->nama }} ({{ $p->jenjang }})</option>
                @endforeach
            </select>
            @error('program_studi_id') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Kode MK</label>
            <input type="text" name="kode" value="{{ old('kode', $mataKuliah->kode) }}" class="border rounded-lg px-4 py-2 w-full" maxlength="20">
            @error('kode') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Nama Mata Kuliah</label>
            <input type="text" name="nama" value="{{ old('nama', $mataKuliah->nama) }}" class="border rounded-lg px-4 py-2 w-full" maxlength="100">
            @error('nama') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">Semester</label>
                <input type="number" name="semester" value="{{ old('semester', $mataKuliah->semester) }}" class="border rounded-lg px-4 py-2 w-full" min="1" max="14">
                @error('semester') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">SKS</label>
                <input type="number" name="sks" value="{{ old('sks', $mataKuliah->sks) }}" class="border rounded-lg px-4 py-2 w-full" min="1" max="24">
                @error('sks') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="flex gap-3">
            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">Update</button>
            <a href="{{ route('admin.mata-kuliah.index') }}" class="bg-gray-400 text-white px-6 py-2 rounded-lg hover:bg-gray-500">Batal</a>
        </div>
    </form>
</div>
@endsection
