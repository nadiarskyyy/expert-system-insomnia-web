<!-- resources/views/dashboard.blade.php -->
@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">

    <!-- Gejala -->
    <a href="{{ route('gejala.index') }}" class="block">
        <div class="bg-white rounded-lg shadow p-6 hover:bg-blue-50 transition cursor-pointer">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                    <i class="fas fa-list text-2xl"></i>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-gray-700">Gejala</h3>
                    <p class="text-2xl font-bold text-gray-900">{{ $totalGejala }}</p>
                </div>
            </div>
        </div>
    </a>

    <!-- Penyakit -->
    <a href="{{ route('penyakit.index') }}" class="block">
        <div class="bg-white rounded-lg shadow p-6 hover:bg-green-50 transition cursor-pointer">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-green-100 text-green-600">
                    <i class="fas fa-disease text-2xl"></i>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-gray-700">Penyakit</h3>
                    <p class="text-2xl font-bold text-gray-900">{{ $totalPenyakit }}</p>
                </div>
            </div>
        </div>
    </a>

    <!-- Rules -->
    <a href="{{ route('rules.index') }}" class="block">
        <div class="bg-white rounded-lg shadow p-6 hover:bg-yellow-50 transition cursor-pointer">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-yellow-100 text-yellow-600">
                    <i class="fas fa-ruler-combined text-2xl"></i>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-gray-700">Rules</h3>
                    <p class="text-2xl font-bold text-gray-900">{{ $totalRules }}</p>
                </div>
            </div>
        </div>
    </a>

    <!-- Riwayat / Konsultasi -->
    <a href="{{ route('diagnosa.riwayat') }}" class="block">
        <div class="bg-white rounded-lg shadow p-6 hover:bg-purple-50 transition cursor-pointer">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-purple-100 text-purple-600">
                    <i class="fas fa-history text-2xl"></i>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-gray-700">Konsultasi</h3>
                    <p class="text-2xl font-bold text-gray-900">{{ $totalKonsultasi ?? 0 }}</p>
                </div>
            </div>
        </div>
    </a>

</div>

<!-- Quick Actions -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-xl font-semibold mb-4">Quick Actions</h3>
        <div class="space-y-3">
            <a href="{{ route('diagnosa.index') }}" 
               class="block w-full bg-blue-600 text-white py-3 px-4 rounded-lg text-center hover:bg-blue-700 transition">
                <i class="fas fa-stethoscope mr-2"></i>Mulai Diagnosa
            </a>
            <a href="{{ route('diagnosa.riwayat') }}" 
               class="block w-full bg-gray-600 text-white py-3 px-4 rounded-lg text-center hover:bg-gray-700 transition">
                <i class="fas fa-history mr-2"></i>Lihat Riwayat
            </a>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-xl font-semibold mb-4">Informasi Sistem</h3>
        <p class="text-gray-600 mb-4">
            Sistem pakar diagnosa insomnia menggunakan metode 
            <strong>Forward Chaining</strong> untuk mengidentifikasi jenis gangguan tidur berdasarkan gejala yang dialami.
        </p>
        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
            <h4 class="font-semibold text-blue-800 mb-2">Cara Penggunaan:</h4>
            <ol class="list-decimal list-inside text-sm text-blue-700 space-y-1">
                <li>Pilih menu "Diagnosa"</li>
                <li>Checklist gejala yang dialami</li>
                <li>Sistem akan menganalisis dan memberikan hasil</li>
                <li>Lihat rekomendasi penanganan</li>
            </ol>
        </div>
    </div>
</div>
@endsection
