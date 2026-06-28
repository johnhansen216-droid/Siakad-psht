@extends('layouts.app')

@section('content')
<div class="mb-6">
    <h1 class="text-3xl font-bold">Presensi</h1>
    <p class="text-gray-600 mt-1">{{ $jadwal->mataKuliah?->nama }} | Kelas {{ $jadwal->kelas }} | {{ $jadwal->hari }} {{ substr($jadwal->jam_mulai, 0, 5) }}-{{ substr($jadwal->jam_selesai, 0, 5) }}</p>
</div>

@if(session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">{{ session('success') }}</div>
@endif

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    {{-- Input Presensi --}}
    <div class="lg:col-span-2">
        <div class="bg-white rounded-xl shadow p-6">
            <form method="GET" class="mb-4 flex gap-2 items-end">
                <div>
                    <label class="block text-sm font-medium mb-1">Tanggal</label>
                    <input type="date" name="tanggal" value="{{ $tanggal->format('Y-m-d') }}"
                           class="border rounded-lg px-4 py-2" onchange="this.form.submit()">
                </div>
                <button type="submit" class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700">Tampilkan</button>
            </form>

            <form method="POST" action="{{ route('dosen.presensi.update', $jadwal) }}">
                @csrf
                <input type="hidden" name="tanggal" value="{{ $tanggal->format('Y-m-d') }}">

                <table class="w-full">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="text-left px-4 py-2">NIM</th>
                            <th class="text-left px-4 py-2">Nama</th>
                            <th class="text-center px-4 py-2">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($presensiList as $item)
                        <tr class="border-t">
                            <td class="px-4 py-2 font-mono text-sm">{{ $item->krs?->mahasiswa?->nim ?? '-' }}</td>
                            <td class="px-4 py-2">{{ $item->krs?->mahasiswa?->nama ?? '-' }}</td>
                            <td class="px-4 py-2 text-center">
                                <select name="presensi[{{ $item->krs->mahasiswa_id }}]" class="border rounded px-2 py-1">
                                    @foreach(['Hadir', 'Izin', 'Sakit', 'Alpha'] as $s)
                                        <option value="{{ $s }}" {{ $item->presensi->status == $s ? 'selected' : '' }}>{{ $s }}</option>
                                    @endforeach
                                </select>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="3" class="text-center py-6 text-gray-500">Belum ada mahasiswa.</td></tr>
                        @endforelse
                    </tbody>
                </table>

                @if($presensiList->isNotEmpty())
                <div class="mt-4">
                    <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">Simpan Presensi</button>
                </div>
                @endif
            </form>
        </div>
    </div>

    {{-- Riwayat Presensi --}}
    <div>
        <div class="bg-white rounded-xl shadow p-6">
            <h2 class="text-lg font-semibold mb-4">Riwayat Presensi</h2>
            <div class="space-y-2 max-h-96 overflow-y-auto">
                @forelse($riwayatPresensi as $r)
                <div class="border rounded-lg p-3 text-sm">
                    <p class="font-medium">{{ \Carbon\Carbon::parse($r->tanggal)->format('d/m/Y') }}</p>
                    <p class="text-gray-500">Hadir: {{ $r->hadir }}/{{ $r->total }}</p>
                </div>
                @empty
                <p class="text-gray-500 text-center py-4">Belum ada riwayat.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
