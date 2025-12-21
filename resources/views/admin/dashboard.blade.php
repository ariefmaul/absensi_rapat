@extends('layouts.admin')

@section('content')
    <h1 class="text-2xl font-bold mb-6">Dashboard Admin</h1>

  

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

        <div class="bg-white p-5 rounded-xl shadow">
            <h3 class="text-gray-600">Total Siswa</h3>
            <p class="text-3xl font-bold text-blue-600">{{ $totalSiswa }}</p>
        </div>

        <div class="bg-white p-5 rounded-xl shadow">
            <h3 class="text-gray-600">Absen Hari Ini</h3>
            <p class="text-3xl font-bold text-green-600">{{ $absenHariIni }}</p>
        </div>

        <div class="bg-white p-5 rounded-xl shadow">
            <h3 class="text-gray-600">Total Absen</h3>
            <p class="text-3xl font-bold text-purple-600">{{ $totalAbsen }}</p>
        </div>

    </div>
@endsection
