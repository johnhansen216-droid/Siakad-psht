@extends('layouts.app')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-3xl font-bold">Dashboard Admin</h1>
    <p class="text-gray-500">{{ now()->format('d F Y') }}</p>
</div>

<div class="grid grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-xl shadow p-6 border-l-4 border-blue-600">
        <p class="text-gray-500 text-sm">Total Mahasiswa</p>
        <p class="text-3xl font-bold mt-1">{{ $totalMahasiswa }}</p>
    </div>
    <div class="bg-white rounded-xl shadow p-6 border-l-4 border-green-600">
        <p class="text-gray-500 text-sm">Total Dosen</p>
        <p class="text-3xl font-bold mt-1">{{ $totalDosen }}</p>
    </div>
    <div class="bg-white rounded-xl shadow p-6 border-l-4 border-purple-600">
        <p class="text-gray-500 text-sm">Mata Kuliah</p>
        <p class="text-3xl font-bold mt-1">{{ $totalMataKuliah }}</p>
    </div>
    <div class="bg-white rounded-xl shadow p-6 border-l-4 border-orange-600">
        <p class="text-gray-500 text-sm">Program Studi</p>
        <p class="text-3xl font-bold mt-1">{{ $totalProgramStudi }}</p>
    </div>
</div>

<div class="grid grid-cols-2 gap-6 mb-8">
    <div class="bg-white rounded-xl shadow p-6">
        <h2 class="text-lg font-semibold mb-4">Mahasiswa per Program Studi</h2>
        <canvas id="mahasiswaPerProdiChart" height="100"></canvas>
    </div>
    <div class="bg-white rounded-xl shadow p-6">
        <h2 class="text-lg font-semibold mb-4">Mata Kuliah per Prodi</h2>
        <canvas id="matkulPerProdiChart" height="100"></canvas>
    </div>
</div>

<div class="grid grid-cols-2 gap-6">
    <div class="bg-white rounded-xl shadow p-6">
        <h2 class="text-lg font-semibold mb-4">Status KRS</h2>
        <canvas id="krsStatusChart" height="100"></canvas>
    </div>
    <div class="bg-white rounded-xl shadow p-6">
        <h2 class="text-lg font-semibold mb-4">Mahasiswa per Angkatan</h2>
        <canvas id="angkatanChart" height="100"></canvas>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    new Chart(document.getElementById('mahasiswaPerProdiChart'), {
        type: 'bar',
        data: {
            labels: @json($mahasiswaPerProdi->pluck('label')),
            datasets: [{
                label: 'Mahasiswa',
                data: @json($mahasiswaPerProdi->pluck('count')),
                backgroundColor: 'rgba(59,130,246,0.5)',
                borderColor: '#3b82f6',
                borderWidth: 2,
            }]
        },
        options: { responsive: true, plugins: { legend: { display: false } } }
    });

    new Chart(document.getElementById('matkulPerProdiChart'), {
        type: 'bar',
        data: {
            labels: @json($matkulPerProdi->pluck('label')),
            datasets: [{
                label: 'Mata Kuliah',
                data: @json($matkulPerProdi->pluck('count')),
                backgroundColor: 'rgba(16,185,129,0.5)',
                borderColor: '#10b981',
                borderWidth: 2,
            }]
        },
        options: { responsive: true, plugins: { legend: { display: false } } }
    });

    new Chart(document.getElementById('krsStatusChart'), {
        type: 'doughnut',
        data: {
            labels: @json($krsStatus->keys()),
            datasets: [{
                data: @json($krsStatus->values()),
                backgroundColor: ['#3b82f6', '#f59e0b', '#10b981', '#ef4444'],
            }]
        },
        options: { responsive: true }
    });

    new Chart(document.getElementById('angkatanChart'), {
        type: 'line',
        data: {
            labels: @json($mahasiswaPerAngkatan->keys()),
            datasets: [{
                label: 'Mahasiswa',
                data: @json($mahasiswaPerAngkatan->values()),
                borderColor: '#8b5cf6',
                backgroundColor: 'rgba(139,92,246,0.1)',
                fill: true,
                tension: 0.3,
            }]
        },
        options: { responsive: true, plugins: { legend: { display: false } } }
    });
});
</script>
@endpush
