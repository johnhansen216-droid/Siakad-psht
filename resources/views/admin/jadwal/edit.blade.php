@extends('layouts.app')

@section('content')
<div class="mb-6"><h1 class="text-3xl font-bold">Edit Jadwal</h1></div>

<div class="bg-white rounded-xl shadow p-6 max-w-lg">
    <form action="{{ route('admin.jadwal.update', $jadwal) }}" method="POST">
        @csrf @method('PUT')

        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Mata Kuliah</label>
            <select name="mata_kuliah_id" class="border rounded-lg px-4 py-2 w-full">
                <option value="">-- Pilih --</option>
                @foreach($mataKuliah as $mk)
                    <option value="{{ $mk->id }}" {{ old('mata_kuliah_id', $jadwal->mata_kuliah_id) == $mk->id ? 'selected' : '' }}>{{ $mk->kode }} - {{ $mk->nama }} (Smt {{ $mk->semester }})</option>
                @endforeach
            </select>
            @error('mata_kuliah_id') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Dosen</label>
            <select name="dosen_id" class="border rounded-lg px-4 py-2 w-full">
                <option value="">-- Pilih --</option>
                @foreach($dosen as $d)
                    <option value="{{ $d->id }}" {{ old('dosen_id', $jadwal->dosen_id) == $d->id ? 'selected' : '' }}>{{ $d->nidn }} - {{ $d->nama }}</option>
                @endforeach
            </select>
            @error('dosen_id') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Tahun Akademik</label>
            <select name="tahun_akademik_id" class="border rounded-lg px-4 py-2 w-full">
                <option value="">-- Pilih --</option>
                @foreach($tahunAkademik as $ta)
                    <option value="{{ $ta->id }}" {{ old('tahun_akademik_id', $jadwal->tahun_akademik_id) == $ta->id ? 'selected' : '' }}>{{ $ta->tahun }} {{ $ta->semester }}</option>
                @endforeach
            </select>
            @error('tahun_akademik_id') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Kelas</label>
            <input type="text" name="kelas" value="{{ old('kelas', $jadwal->kelas) }}" class="border rounded-lg px-4 py-2 w-full" maxlength="10">
            @error('kelas') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Hari</label>
            <select name="hari" class="border rounded-lg px-4 py-2 w-full">
                @foreach(['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'] as $h)
                    <option value="{{ $h }}" {{ old('hari', $jadwal->hari) == $h ? 'selected' : '' }}>{{ $h }}</option>
                @endforeach
            </select>
            @error('hari') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">Jam Mulai</label>
                <input type="time" name="jam_mulai" value="{{ old('jam_mulai', $jadwal->jam_mulai) }}" class="border rounded-lg px-4 py-2 w-full">
                @error('jam_mulai') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">Jam Selesai</label>
                <input type="time" name="jam_selesai" value="{{ old('jam_selesai', $jadwal->jam_selesai) }}" class="border rounded-lg px-4 py-2 w-full">
                @error('jam_selesai') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="flex gap-3">
            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">Update</button>
            <a href="{{ route('admin.jadwal.index') }}" class="bg-gray-400 text-white px-6 py-2 rounded-lg hover:bg-gray-500">Batal</a>
        </div>
    </form>
</div>
@endsection
