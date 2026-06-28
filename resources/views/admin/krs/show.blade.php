@extends('layouts.app')

@section('content')
<div class="mb-6">
    <h1 class="text-3xl font-bold">Detail KRS</h1>
    <p class="text-gray-600 mt-1">Pengajuan oleh: <strong>{{ $krs->mahasiswa?->nama }}</strong> ({{ $krs->mahasiswa?->nim }})</p>
</div>

@if(session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">{{ session('success') }}</div>
@endif

<div class="bg-white rounded-xl shadow p-6 mb-6">
    <div class="grid grid-cols-2 gap-4 mb-4">
        <div>
            <p><strong>Nama:</strong> {{ $krs->mahasiswa?->nama }}</p>
            <p><strong>NIM:</strong> {{ $krs->mahasiswa?->nim }}</p>
            <p><strong>Prodi:</strong> {{ $krs->mahasiswa?->programStudi?->nama ?? '-' }}</p>
        </div>
        <div>
            <p><strong>Tahun Akademik:</strong> {{ $krs->tahunAkademik?->tahun }} {{ $krs->tahunAkademik?->semester }}</p>
            <p><strong>Tanggal:</strong> {{ $krs->tanggal_pengisian ? \Carbon\Carbon::parse($krs->tanggal_pengisian)->format('d/m/Y') : '-' }}</p>
            <p><strong>Status:</strong>
                @if($krs->status == 'Menunggu')
                    <span class="bg-blue-100 text-blue-700 px-2 py-1 rounded text-sm">Menunggu</span>
                @elseif($krs->status == 'Disetujui')
                    <span class="bg-green-100 text-green-700 px-2 py-1 rounded text-sm">Disetujui</span>
                @else
                    <span class="bg-red-100 text-red-700 px-2 py-1 rounded text-sm">Ditolak</span>
                @endif
            </p>
        </div>
    </div>

    <table class="w-full">
        <thead class="bg-gray-100">
            <tr>
                <th class="text-left px-4 py-2">Kode</th>
                <th class="text-left px-4 py-2">Mata Kuliah</th>
                <th class="text-center px-4 py-2">SKS</th>
                <th class="text-center px-4 py-2">Dosen</th>
                <th class="text-center px-4 py-2">Jadwal</th>
            </tr>
        </thead>
        <tbody>
            @php $totalSks = 0; @endphp
            @forelse($krs->detailKrs as $d)
            @php $totalSks += $d->jadwal?->mataKuliah?->sks ?? 0; @endphp
            <tr class="border-t">
                <td class="px-4 py-2 font-mono text-sm">{{ $d->jadwal?->mataKuliah?->kode ?? '-' }}</td>
                <td class="px-4 py-2">{{ $d->jadwal?->mataKuliah?->nama ?? '-' }}</td>
                <td class="px-4 py-2 text-center">{{ $d->jadwal?->mataKuliah?->sks ?? 0 }}</td>
                <td class="px-4 py-2 text-center">{{ $d->jadwal?->dosen?->nama ?? '-' }}</td>
                <td class="px-4 py-2 text-center text-sm">{{ $d->jadwal?->hari }} {{ substr($d->jadwal?->jam_mulai, 0, 5) }}-{{ substr($d->jadwal?->jam_selesai, 0, 5) }}</td>
            </tr>
            @empty
            <tr><td colspan="5" class="text-center py-4 text-gray-500">Tidak ada mata kuliah.</td></tr>
            @endforelse
        </tbody>
        <tfoot class="bg-gray-50 font-semibold">
            <tr>
                <td colspan="2" class="px-4 py-2">Total SKS</td>
                <td class="px-4 py-2 text-center">{{ $totalSks }}</td>
                <td colspan="2"></td>
            </tr>
        </tfoot>
    </table>
</div>

@if($krs->status == 'Menunggu')
<div class="flex gap-3">
    <form action="{{ route('admin.krs.approve', $krs) }}" method="POST"
          onsubmit="return confirm('Setujui KRS ini?')">
        @csrf
        <button type="submit" class="bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700">Setujui</button>
    </form>
    <form action="{{ route('admin.krs.reject', $krs) }}" method="POST"
          onsubmit="return confirm('Tolak KRS ini?')">
        @csrf
        <button type="submit" class="bg-red-600 text-white px-6 py-2 rounded-lg hover:bg-red-700">Tolak</button>
    </form>
    <a href="{{ route('admin.krs.index') }}" class="bg-gray-400 text-white px-6 py-2 rounded-lg hover:bg-gray-500">Kembali</a>
</div>
@endif
@endsection
