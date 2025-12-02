@extends('layouts.app')

@section('title', 'Hasil Diagnosa')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">
            <i class="fas fa-clipboard-check mr-2 text-green-600"></i>Hasil Diagnosa
        </h2>

        @if($hasilDiagnosa['penyakit'])
            <!-- Hasil Ditemukan -->
            <div class="mb-6 p-4 border border-green-200 rounded-lg bg-green-50">
                <div class="flex items-center mb-3">
                    <i class="fas fa-disease text-2xl text-green-600 mr-3"></i>
                    <h3 class="text-xl font-semibold text-green-800">
                        {{ $hasilDiagnosa['penyakit']->nama_penyakit }}
                    </h3>
                </div>
                
                <!-- Confidence Level -->
                <div class="mb-4">
                    <div class="flex justify-between items-center mb-2">
                        <span class="text-sm font-medium text-gray-700">Tingkat Kecocokan:</span>
                        <span class="text-sm font-bold text-blue-600">
                            {{ $hasilDiagnosa['confidence'] }}%
                        </span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="bg-blue-600 h-2 rounded-full" style="width: '{{ $hasilDiagnosa['confidence'] }}%';"></div>
                    </div>
                    <p class="text-xs text-gray-500 mt-1">
                        Cocok {{ $hasilDiagnosa['total_matched'] }} dari {{ $hasilDiagnosa['total_rules'] }} gejala
                    </p>
                </div>
            </div>

            <!-- Gejala yang Cocok -->
            <div class="mb-6">
                <h4 class="text-lg font-semibold text-gray-700 mb-3">
                    <i class="fas fa-check-circle text-green-500 mr-2"></i>Gejala yang Cocok:
                </h4>
                <div class="space-y-2">
                    @foreach($hasilDiagnosa['matched_gejala'] as $gejala)
                        <div class="flex items-center p-2 bg-green-50 border border-green-200 rounded">
                            <i class="fas fa-check text-green-600 mr-3"></i>
                            <div>
                                <span class="font-medium text-gray-800">{{ $gejala->kode_gejala }}</span>
                                <span class="text-gray-600">- {{ $gejala->nama_gejala }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Deskripsi Penyakit -->
            <div class="mb-6">
                <h4 class="text-lg font-semibold text-gray-700 mb-3">
                    <i class="fas fa-info-circle text-blue-500 mr-2"></i>Deskripsi:
                </h4>
                <p class="text-gray-600 bg-blue-50 p-4 rounded-lg border border-blue-200">
                    {{ $hasilDiagnosa['penyakit']->deskripsi }}
                </p>
            </div>

            <!-- Rekomendasi Penanganan -->
            <div class="mb-6">
                <h4 class="text-lg font-semibold text-gray-700 mb-3">
                    <i class="fas fa-lightbulb text-yellow-500 mr-2"></i>Rekomendasi Penanganan:
                </h4>
                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 whitespace-pre-line">
                    {{ $hasilDiagnosa['penyakit']->solusi }}
                </div>
            </div>

            <!-- Analisis Komorbiditas (TAMBAHAN BARU) -->
            @if(isset($comorbidityAnalysis) && (count($comorbidityAnalysis['comorbidities']) > 0 || count($comorbidityAnalysis['warnings']) > 0))
            <div class="mb-6">
                <h4 class="text-lg font-semibold text-gray-700 mb-3">
                    <i class="fas fa-exclamation-triangle text-orange-500 mr-2"></i>Analisis Tambahan
                </h4>
                
                @foreach($comorbidityAnalysis['warnings'] as $warning)
                <div class="bg-orange-50 border border-orange-200 rounded-lg p-4 mb-3">
                    <p class="text-orange-800">{{ $warning }}</p>
                </div>
                @endforeach
                
                @foreach($comorbidityAnalysis['comorbidities'] as $comorbidity)
                <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-3">
                    <h5 class="font-semibold text-red-800 mb-2">{{ $comorbidity['message'] }}</h5>
                    <p class="text-red-700 text-sm">{{ $comorbidity['recommendation'] }}</p>
                </div>
                @endforeach
            </div>
            @endif

        @else
            <!-- Tidak Ditemukan -->
            <div class="text-center py-8">
                <i class="fas fa-search text-4xl text-gray-400 mb-4"></i>
                <h3 class="text-xl font-semibold text-gray-700 mb-2">Tidak Ditemukan Diagnosa</h3>
                <p class="text-gray-600 mb-4">
                    Berdasarkan gejala yang dipilih, sistem tidak dapat mengidentifikasi jenis insomnia tertentu.
                    Tingkat kecocokan gejala kurang dari 70%.
                </p>
                <p class="text-sm text-gray-500">
                    Silakan konsultasi dengan dokter untuk pemeriksaan lebih lanjut.
                </p>
            </div>
        @endif

        <!-- Actions -->
        <div class="flex flex-col sm:flex-row gap-4 justify-between pt-6 border-t border-gray-200">
            <a href="{{ route('diagnosa.index') }}" 
               class="bg-blue-600 text-white py-2 px-6 rounded-lg hover:bg-blue-700 transition text-center">
                <i class="fas fa-redo mr-2"></i>Diagnosa Ulang
            </a>
            <a href="{{ route('dashboard') }}" 
               class="bg-gray-600 text-white py-2 px-6 rounded-lg hover:bg-gray-700 transition text-center">
                <i class="fas fa-home mr-2"></i>Kembali ke Dashboard
            </a>
            @if($hasilDiagnosa['penyakit'])
                <button onclick="window.print()" 
                        class="bg-green-600 text-white py-2 px-6 rounded-lg hover:bg-green-700 transition text-center">
                    <i class="fas fa-print mr-2"></i>Cetak Hasil
                </button>
            @endif
        </div>
    </div>
</div>

<style>
@media print {
    nav, footer, .no-print {
        display: none !important;
    }
    body {
        background: white !important;
    }
    .bg-white {
        background: white !important;
        box-shadow: none !important;
        border: 1px solid #ccc !important;
    }
}
</style>
@endsection