@extends('layouts.app')

@section('content')
<div class="mb-6"><h1 class="text-3xl font-bold">Edit Dosen</h1></div>

<div class="bg-white rounded-xl shadow p-6 max-w-lg">
    <form action="{{ route('admin.dosen.update', $dosen) }}" method="POST">
        @csrf @method('PUT')

        <div class="mb-4 bg-blue-50 border border-blue-200 rounded-lg p-3 text-sm text-blue-700">
            Akun login: <strong>{{ $dosen->user->username }}</strong> (password tidak bisa diubah dari sini).
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">NIDN</label>
            <input type="text" name="nidn" value="{{ old('nidn', $dosen->nidn) }}" class="border rounded-lg px-4 py-2 w-full" maxlength="20">
            @error('nidn') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Nama Lengkap</label>
            <input type="text" name="nama" value="{{ old('nama', $dosen->nama) }}" class="border rounded-lg px-4 py-2 w-full" maxlength="100">
            @error('nama') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Jenis Kelamin</label>
            <select name="jenis_kelamin" class="border rounded-lg px-4 py-2 w-full">
                <option value="L" {{ old('jenis_kelamin', $dosen->jenis_kelamin) == 'L' ? 'selected' : '' }}>Laki-laki</option>
                <option value="P" {{ old('jenis_kelamin', $dosen->jenis_kelamin) == 'P' ? 'selected' : '' }}>Perempuan</option>
            </select>
            @error('jenis_kelamin') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">Tempat Lahir</label>
                <input type="text" name="tempat_lahir" value="{{ old('tempat_lahir', $dosen->tempat_lahir) }}" class="border rounded-lg px-4 py-2 w-full" maxlength="100">
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">Tanggal Lahir</label>
                <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', $dosen->tanggal_lahir ? $dosen->tanggal_lahir->format('Y-m-d') : '') }}" class="border rounded-lg px-4 py-2 w-full">
            </div>
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Alamat</label>
            <textarea name="alamat" class="border rounded-lg px-4 py-2 w-full" rows="2">{{ old('alamat', $dosen->alamat) }}</textarea>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">No. HP</label>
                <input type="text" name="no_hp" value="{{ old('no_hp', $dosen->no_hp) }}" class="border rounded-lg px-4 py-2 w-full" maxlength="20">
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email', $dosen->email) }}" class="border rounded-lg px-4 py-2 w-full" maxlength="100">
            </div>
        </div>

        <div class="flex gap-3">
            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">Update</button>
            <a href="{{ route('admin.dosen.index') }}" class="bg-gray-400 text-white px-6 py-2 rounded-lg hover:bg-gray-500">Batal</a>
        </div>
    </form>
</div>
@endsection
