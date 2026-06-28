@extends('layouts.app')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-3xl font-bold">Dashboard Mahasiswa</h1>
    <p class="text-gray-500">{{ now()->format('d F Y') }}</p>
</div>

<div class="grid grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-xl shadow p-6 border-l-4 border-blue-600">
        <p class="text-gray-500 text-sm">IPK</p>
        <p class="text-3xl font-bold mt-1">{{ number_format($ipk, 2) }}</p>
    </div>
    <div class="bg-white rounded-xl shadow p-6 border-l-4 border-green-600">
        <p class="text-gray-500 text-sm">Total SKS</p>
        <p class="text-3xl font-bold mt-1">{{ $totalSks }}</p>
    </div>
    <div class="bg-white rounded-xl shadow p-6 border-l-4 border-purple-600">
        <p class="text-gray-500 text-sm">Mata Kuliah</p>
        <p class="text-3xl font-bold mt-1">{{ $totalMatkul }}</p>
    </div>
    <div class="bg-white rounded-xl shadow p-6 border-l-4 border-orange-600">
        <p class="text-gray-500 text-sm">Status KRS</p>
        <p class="text-lg font-semibold mt-2 {{ $statusKrs == 'Aktif' ? 'text-green-600' : 'text-gray-500' }}">
            {{ $statusKrs }}
        </p>
    </div>
</div>

<div class="grid grid-cols-2 gap-6 mb-8">
    <div class="bg-white rounded-xl shadow p-6">
        <h2 class="text-lg font-semibold mb-4">IP per Semester</h2>
        <canvas id="ipSemesterChart" height="100"></canvas>
    </div>
    <div class="bg-white rounded-xl shadow p-6">
        <h2 class="text-lg font-semibold mb-4">Distribusi Nilai</h2>
        <canvas id="nilaiChart" height="100"></canvas>
    </div>
</div>

<div class="bg-white rounded-xl shadow p-6">
    <h2 class="text-lg font-semibold mb-4">Jadwal Semester Ini</h2>
    @forelse($jadwalSemester as $j)
        <div class="border rounded-lg p-4 mb-3 flex items-center justify-between hover:bg-gray-50">
            <div>
                <p class="font-medium">{{ $j->mataKuliah?->nama ?? '-' }}</p>
                <p class="text-sm text-gray-500">
                    {{ $j->hari }}, {{ substr($j->jam_mulai, 0, 5) }} - {{ substr($j->jam_selesai, 0, 5) }}
                    | {{ $j->dosen?->nama ?? '-' }}
                </p>
            </div>
            <span class="text-xs px-2 py-1 rounded bg-blue-100 text-blue-700">{{ $j->kelas }}</span>
        </div>
    @empty
        <p class="text-gray-500 text-center py-6">Belum ada jadwal semester ini.</p>
    @endforelse
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    new Chart(document.getElementById('ipSemesterChart'), {
        type: 'line',
        data: {
            labels: @json($ipPerSemester->pluck('label')),
            datasets: [{
                label: 'IP',
                data: @json($ipPerSemester->pluck('ip')),
                borderColor: '#3b82f6',
                backgroundColor: 'rgba(59,130,246,0.1)',
                fill: true,
                tension: 0.3,
                pointBackgroundColor: '#3b82f6',
            }]
        },
        options: {
            responsive: true,
            scales: { y: { min: 0, max: 4 } },
            plugins: { legend: { display: false } }
        }
    });

    new Chart(document.getElementById('nilaiChart'), {
        type: 'doughnut',
        data: {
            labels: @json($distribusiNilai->pluck('label')),
            datasets: [{
                data: @json($distribusiNilai->pluck('count')),
                backgroundColor: ['#10b981', '#3b82f6', '#8b5cf6', '#f59e0b', '#f97316', '#ef4444', '#ec4899', '#6b7280'],
            }]
        },
        options: { responsive: true }
    });
});
</script>
@endpush
