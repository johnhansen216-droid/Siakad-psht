@extends('layouts.app')

@section('content')
<div class="mb-6"><h1 class="text-3xl font-bold">Edit Program Studi</h1></div>

<div class="bg-white rounded-xl shadow p-6 max-w-lg">
    <form action="{{ route('admin.program-studi.update', $programStudi) }}" method="POST">
        @csrf @method('PUT')

        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Fakultas</label>
            <select name="fakultas_id" class="border rounded-lg px-4 py-2 w-full">
                <option value="">-- Pilih Fakultas --</option>
                @foreach($fakultas as $f)
                    <option value="{{ $f->id }}" {{ old('fakultas_id', $programStudi->fakultas_id) == $f->id ? 'selected' : '' }}>{{ $f->kode }} - {{ $f->nama }}</option>
                @endforeach
            </select>
            @error('fakultas_id') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Kode Prodi</label>
            <input type="text" name="kode" value="{{ old('kode', $programStudi->kode) }}" class="border rounded-lg px-4 py-2 w-full" maxlength="10">
            @error('kode') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Nama Prodi</label>
            <input type="text" name="nama" value="{{ old('nama', $programStudi->nama) }}" class="border rounded-lg px-4 py-2 w-full" maxlength="100">
            @error('nama') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Jenjang</label>
            <select name="jenjang" class="border rounded-lg px-4 py-2 w-full">
                @foreach(['D3','D4','S1','S2','S3'] as $j)
                    <option value="{{ $j }}" {{ old('jenjang', $programStudi->jenjang) == $j ? 'selected' : '' }}>{{ $j }}</option>
                @endforeach
            </select>
            @error('jenjang') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="flex gap-3">
            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">Update</button>
            <a href="{{ route('admin.program-studi.index') }}" class="bg-gray-400 text-white px-6 py-2 rounded-lg hover:bg-gray-500">Batal</a>
        </div>
    </form>
</div>
@endsection
