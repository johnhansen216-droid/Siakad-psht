@extends('layouts.app')

@section('content')
<div class="mb-6">
    <h1 class="text-3xl font-bold">Detail KRS</h1>
    <p class="text-gray-600 mt-1">
        {{ $krs->tahunAkademik?->tahun }} {{ $krs->tahunAkademik?->semester }}
        |
        Status:
        @if($krs->status == 'Draft')
            <span class="bg-yellow-100 text-yellow-700 px-2 py-1 rounded text-sm">Draft</span>
        @elseif($krs->status == 'Menunggu')
            <span class="bg-blue-100 text-blue-700 px-2 py-1 rounded text-sm">Menunggu</span>
        @elseif($krs->status == 'Disetujui')
            <span class="bg-green-100 text-green-700 px-2 py-1 rounded text-sm">Disetujui</span>
        @else
            <span class="bg-red-100 text-red-700 px-2 py-1 rounded text-sm">Ditolak</span>
        @endif
    </p>
</div>

@if(session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">{{ session('error') }}</div>
@endif

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    {{-- Left: Selected courses --}}
    <div>
        <div class="bg-white rounded-xl shadow p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-xl font-semibold">Mata Kuliah Dipilih</h2>
                <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded text-sm font-semibold">Total SKS: {{ $totalSks }}</span>
            </div>

            <table class="w-full">
                <thead>
                    <tr class="border-b">
                        <th class="text-left py-2">Kode</th>
                        <th class="text-left py-2">Mata Kuliah</th>
                        <th class="text-center py-2">SKS</th>
                        <th class="text-center py-2">Jadwal</th>
                        @if($krs->status == 'Draft')
                        <th class="text-center py-2">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse($detailKrs as $d)
                    <tr class="border-t">
                        <td class="py-2 font-mono text-sm">{{ $d->jadwal?->mataKuliah?->kode ?? '-' }}</td>
                        <td class="py-2">{{ $d->jadwal?->mataKuliah?->nama ?? '-' }}</td>
                        <td class="py-2 text-center">{{ $d->jadwal?->mataKuliah?->sks ?? 0 }}</td>
                        <td class="py-2 text-center text-sm">{{ $d->jadwal?->hari }} {{ substr($d->jadwal?->jam_mulai, 0, 5) }}</td>
                        @if($krs->status == 'Draft')
                        <td class="py-2 text-center">
                            <form action="{{ route('mahasiswa.krs.remove-jadwal', [$krs, $d]) }}" method="POST"
                                  onsubmit="return confirm('Hapus mata kuliah ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline text-sm">Hapus</button>
                            </form>
                        </td>
                        @endif
                    </tr>
                    @empty
                    <tr>
                        <td colspan="{{ $krs->status == 'Draft' ? 5 : 4 }}" class="text-center py-6 text-gray-500">
                            Belum ada mata kuliah. Pilih dari daftar di samping.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

            @if($krs->status == 'Draft')
            <div class="mt-6 flex gap-3">
                <form action="{{ route('mahasiswa.krs.submit', $krs) }}" method="POST"
                      onsubmit="return confirm('Kirim KRS untuk disetujui?')">
                    @csrf
                    <button type="submit" class="bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700">
                        Kirim untuk Disetujui
                    </button>
                </form>
                <a href="{{ route('mahasiswa.krs.index') }}" class="bg-gray-400 text-white px-6 py-2 rounded-lg hover:bg-gray-500">
                    Kembali
                </a>
            </div>
            @else
            <div class="mt-6">
                <a href="{{ route('mahasiswa.krs.index') }}" class="bg-gray-400 text-white px-6 py-2 rounded-lg hover:bg-gray-500">
                    Kembali
                </a>
            </div>
            @endif
        </div>
    </div>

    {{-- Right: Available courses (only when draft) --}}
    @if($krs->status == 'Draft')
    <div>
        <div class="bg-white rounded-xl shadow p-6">
            <h2 class="text-xl font-semibold mb-4">Tambah Mata Kuliah</h2>

            <div class="space-y-2 max-h-96 overflow-y-auto">
                @forelse($jadwalTersedia as $j)
                <div class="border rounded-lg p-3 hover:bg-gray-50">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="font-medium">{{ $j->mataKuliah?->kode }} - {{ $j->mataKuliah?->nama }}</p>
                            <p class="text-sm text-gray-500">{{ $j->dosen?->nama }} | {{ $j->hari }}, {{ substr($j->jam_mulai, 0, 5) }}-{{ substr($j->jam_selesai, 0, 5) }} | Kelas {{ $j->kelas }} | {{ $j->mataKuliah?->sks }} SKS</p>
                        </div>
                        <form action="{{ route('mahasiswa.krs.add-jadwal', $krs) }}" method="POST">
                            @csrf
                            <input type="hidden" name="jadwal_id" value="{{ $j->id }}">
                            <button type="submit" class="bg-blue-600 text-white px-3 py-1 rounded text-sm hover:bg-blue-700">+</button>
                        </form>
                    </div>
                </div>
                @empty
                <p class="text-gray-500 text-center py-4">Semua jadwal sudah ditambahkan.</p>
                @endforelse
            </div>
        </div>
    </div>
    @endif
</div>

{{-- Print-friendly KRS --}}
@if($krs->status == 'Disetujui')
<div class="mt-6 bg-white rounded-xl shadow p-6">
    <h2 class="text-xl font-semibold mb-2">KRS - {{ $krs->tahunAkademik?->tahun }} {{ $krs->tahunAkademik?->semester }}</h2>
    <p><strong>Nama:</strong> {{ auth()->user()->mahasiswa?->nama }}</p>
    <p><strong>NIM:</strong> {{ auth()->user()->mahasiswa?->nim }}</p>
    <p><strong>Prodi:</strong> {{ auth()->user()->mahasiswa?->programStudi?->nama }}</p>
    <p><strong>Total SKS:</strong> {{ $totalSks }}</p>
</div>
@endif
@endsection
