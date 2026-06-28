@extends('layouts.app')

@section('content')

<h1 class="text-3xl font-bold mb-6">

    Dashboard Admin

</h1>

<div class="grid grid-cols-4 gap-6">

    <div class="bg-white rounded-xl shadow p-6">

        <h3 class="text-gray-500">

            Total Mahasiswa

        </h3>

        <p class="text-3xl font-bold mt-2">

            {{ $totalMahasiswa }}

        </p>

    </div>

    <div class="bg-white rounded-xl shadow p-6">

        <h3 class="text-gray-500">

            Total Dosen

        </h3>

        <p class="text-3xl font-bold mt-2">

            {{ $totalDosen }}

        </p>

    </div>

    <div class="bg-white rounded-xl shadow p-6">

        <h3 class="text-gray-500">

            Mata Kuliah

        </h3>

        <p class="text-3xl font-bold mt-2">

            {{ $totalMataKuliah }}

        </p>

    </div>

    <div class="bg-white rounded-xl shadow p-6">

        <h3 class="text-gray-500">

            Program Studi

        </h3>

        <p class="text-3xl font-bold mt-2">

            {{ $totalProgramStudi }}

        </p>

    </div>

</div>

@endsection