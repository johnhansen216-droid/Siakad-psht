@extends('layouts.app')

@section('content')
<div class="mb-6">
    <h1 class="text-3xl font-bold">Input Nilai</h1>
    <p class="text-gray-600 mt-1">{{ $jadwal->mataKuliah?->nama }} | Kelas {{ $jadwal->kelas }} | {{ $jadwal->hari }} {{ substr($jadwal->jam_mulai, 0, 5) }}-{{ substr($jadwal->jam_selesai, 0, 5) }}</p>
</div>

@if(session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">{{ session('success') }}</div>
@endif

<form method="POST" action="{{ route('dosen.nilai.update', $jadwal) }}">
    @csrf

    <div class="bg-white rounded-xl shadow overflow-hidden">
        <table class="w-full">
            <thead class="bg-slate-900 text-white">
                <tr>
                    <th class="text-left px-4 py-3">NIM</th>
                    <th class="text-left px-4 py-3">Nama</th>
                    <th class="text-center px-4 py-3">Tugas (20%)</th>
                    <th class="text-center px-4 py-3">UTS (35%)</th>
                    <th class="text-center px-4 py-3">UAS (45%)</th>
                    <th class="text-center px-4 py-3">N. Akhir</th>
                    <th class="text-center px-4 py-3">Huruf</th>
                </tr>
            </thead>
            <tbody>
                @forelse($mahasiswaList as $item)
                <tr class="border-t hover:bg-gray-50">
                    <td class="px-4 py-2 font-mono text-sm">{{ $item->krs?->mahasiswa?->nim ?? '-' }}</td>
                    <td class="px-4 py-2">{{ $item->krs?->mahasiswa?->nama ?? '-' }}</td>
                    <td class="px-4 py-2">
                        <input type="number" name="nilai[{{ $item->krs->mahasiswa_id }}][tugas]"
                               value="{{ old('nilai.' . $item->krs->mahasiswa_id . '.tugas', $item->nilai->tugas) }}"
                               class="border rounded px-2 py-1 w-20 text-center" step="0.01" min="0" max="100">
                    </td>
                    <td class="px-4 py-2">
                        <input type="number" name="nilai[{{ $item->krs->mahasiswa_id }}][uts]"
                               value="{{ old('nilai.' . $item->krs->mahasiswa_id . '.uts', $item->nilai->uts) }}"
                               class="border rounded px-2 py-1 w-20 text-center" step="0.01" min="0" max="100">
                    </td>
                    <td class="px-4 py-2">
                        <input type="number" name="nilai[{{ $item->krs->mahasiswa_id }}][uas]"
                               value="{{ old('nilai.' . $item->krs->mahasiswa_id . '.uas', $item->nilai->uas) }}"
                               class="border rounded px-2 py-1 w-20 text-center" step="0.01" min="0" max="100">
                    </td>
                    <td class="px-4 py-2 text-center font-semibold">{{ $item->nilai->nilai_akhir }}</td>
                    <td class="px-4 py-2 text-center font-bold">{{ $item->nilai->nilai_huruf }}</td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center px-6 py-10 text-gray-500">Belum ada mahasiswa terdaftar.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($mahasiswaList->isNotEmpty())
    <div class="mt-4 flex gap-3">
        <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">Simpan Nilai</button>
        <a href="{{ route('dosen.nilai.index') }}" class="bg-gray-400 text-white px-6 py-2 rounded-lg hover:bg-gray-500">Kembali</a>
    </div>
    @endif
</form>
@endsection
