@extends('layouts.app')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-3xl font-bold">Dashboard Dosen</h1>
    <p class="text-gray-500">{{ now()->format('d F Y') }}</p>
</div>

<div class="grid grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-xl shadow p-6 border-l-4 border-blue-600">
        <p class="text-gray-500 text-sm">Jadwal Mengajar</p>
        <p class="text-3xl font-bold mt-1">{{ $totalJadwal }}</p>
    </div>
    <div class="bg-white rounded-xl shadow p-6 border-l-4 border-green-600">
        <p class="text-gray-500 text-sm">Total SKS Diajar</p>
        <p class="text-3xl font-bold mt-1">{{ $totalSksDiajar }}</p>
    </div>
    <div class="bg-white rounded-xl shadow p-6 border-l-4 border-purple-600">
        <p class="text-gray-500 text-sm">Total Mahasiswa</p>
        <p class="text-3xl font-bold mt-1">{{ $totalMahasiswa }}</p>
    </div>
    <div class="bg-white rounded-xl shadow p-6 border-l-4 border-orange-600">
        <p class="text-gray-500 text-sm">Belum Dinilai</p>
        <p class="text-3xl font-bold mt-1">{{ $belumDinilai }}</p>
    </div>
</div>

<div class="grid grid-cols-3 gap-6 mb-8">
    <div class="col-span-2 bg-white rounded-xl shadow p-6">
        <h2 class="text-lg font-semibold mb-4">Jadwal per Hari</h2>
        <canvas id="jadwalChart" height="80"></canvas>
    </div>
    <div class="bg-white rounded-xl shadow p-6">
        <h2 class="text-lg font-semibold mb-4">Ringkasan</h2>
        <div class="space-y-4 mt-4">
            <div class="flex justify-between items-center pb-3 border-b">
                <span class="text-gray-600">Total Jadwal</span>
                <span class="font-bold text-xl">{{ $totalJadwal }}</span>
            </div>
            <div class="flex justify-between items-center pb-3 border-b">
                <span class="text-gray-600">Jadwal Hari Ini</span>
                <span class="font-bold text-xl">{{ $jadwalHariIni->count() }}</span>
            </div>
            <div class="flex justify-between items-center pb-3 border-b">
                <span class="text-gray-600">Total Mahasiswa</span>
                <span class="font-bold text-xl">{{ $totalMahasiswa }}</span>
            </div>
            <div class="flex justify-between items-center">
                <span class="text-gray-600">Perlu Dinilai</span>
                <span class="font-bold text-xl {{ $belumDinilai > 0 ? 'text-red-600' : '' }}">{{ $belumDinilai }}</span>
            </div>
        </div>
    </div>
</div>

<div class="bg-white rounded-xl shadow p-6">
    <h2 class="text-lg font-semibold mb-4">Jadwal Hari Ini</h2>
    @forelse($jadwalHariIni as $j)
        <div class="border rounded-lg p-4 mb-3 flex items-center justify-between hover:bg-gray-50">
            <div>
                <p class="font-medium">{{ $j->mataKuliah?->nama ?? '-' }}</p>
                <p class="text-sm text-gray-500">Kelas {{ $j->kelas }} | {{ substr($j->jam_mulai, 0, 5) }} - {{ substr($j->jam_selesai, 0, 5) }}</p>
            </div>
            <span class="text-xs px-2 py-1 rounded bg-blue-100 text-blue-700">{{ $j->kelas }}</span>
        </div>
    @empty
        <p class="text-gray-500 text-center py-6">Tidak ada jadwal hari ini.</p>
    @endforelse
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    new Chart(document.getElementById('jadwalChart'), {
        type: 'line',
        data: {
            labels: @json($jadwalChart->pluck('label')),
            datasets: [{
                label: 'Jadwal',
                data: @json($jadwalChart->pluck('count')),
                borderColor: '#3b82f6',
                backgroundColor: 'rgba(59,130,246,0.1)',
                fill: true,
                tension: 0.3,
                pointBackgroundColor: '#3b82f6',
            }]
        },
        options: {
            responsive: true,
            scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } },
            plugins: { legend: { display: false } }
        }
    });
});
</script>
@endpush
