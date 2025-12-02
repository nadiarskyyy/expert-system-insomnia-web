@extends('layouts.app') {{-- ATAU layouts.main sesuai layout Anda --}}

@section('title', 'Hasil Diagnosa')

@section('content')
<div class="p-8 fade-in">
    <!-- Progress Bar / Stepper -->
    <div class="mb-10">
        <div class="flex items-center justify-between mb-4">
            <!-- Step 1 -->
            <div class="flex flex-col items-center">
                <div class="w-10 h-10 rounded-full bg-green-600 text-white flex items-center justify-center mb-2">
                    <i class="fas fa-check"></i>
                </div>
                <span class="text-sm font-medium text-green-600">Identitas</span>
            </div>
            
            <!-- Step 2 -->
            <div class="flex flex-col items-center">
                <div class="w-10 h-10 rounded-full bg-green-600 text-white flex items-center justify-center mb-2">
                    <i class="fas fa-check"></i>
                </div>
                <span class="text-sm font-medium text-green-600">Gejala</span>
            </div>
            
           <!-- Step 3 (Current) -->
<div class="flex flex-col items-center">
    <div class="w-12 h-12 rounded-full bg-green-600 text-white flex items-center justify-center mb-2 border-4 border-white shadow-lg">
        <i class="fas fa-check"></i> <!-- Ganti dari fa-file-medical-alt jadi fa-check -->
    </div>
    <span class="text-sm font-medium text-green-600 font-bold">Hasil</span>
</div>
            
          <!-- Step 4 - Riwayat -->
<div class="flex flex-col items-center">
    <div class="w-10 h-10 rounded-full bg-green-600 text-white flex items-center justify-center mb-2">
        <i class="fas fa-check"></i> <!-- Ganti dari fa-history jadi fa-check -->
    </div>
    <span class="text-sm font-medium text-green-600">Riwayat</span> <!-- Ganti text-gray-400 jadi text-green-600 -->
</div>
        </div>
        
      <!-- Progress Line -->
<div class="relative">
    <div class="absolute top-5 left-0 right-0 h-1 bg-gray-200 z-0"></div>
    <!-- Ganti dari right-1/2 menjadi right-0 (100% hijau) -->
    <div class="absolute top-5 left-0 right-0 h-1 bg-green-600 z-10"></div>
</div>
    </div>

    <!-- Header Hasil -->
    <div class="flex items-center mb-8">
        <div class="{{ $diagnosa['hasil']['warna'] ?? 'bg-blue-100 border border-blue-300' }} p-3 rounded-xl mr-4">
            <i class="fas fa-file-medical-alt text-2xl text-blue-600"></i>
        </div>
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Hasil Diagnosa</h2>
            <p class="text-gray-600">Berikut adalah hasil evaluasi gejala insomnia Anda</p>
        </div>
    </div>

    <!-- Ringkasan Hasil -->
    <div class="mb-10">
        <div class="rounded-2xl p-8 mb-6 text-center {{ $diagnosa['hasil']['warna'] ?? 'bg-blue-100 border border-blue-300' }} border">
            <div class="inline-block bg-white rounded-full p-4 mb-4 shadow-lg">
                <i class="fas fa-clipboard-check text-4xl text-blue-600"></i>
            </div>
            <h3 class="text-2xl font-bold mb-3">{{ $diagnosa['hasil']['level'] ?? 'Hasil Diagnosa' }}</h3>
            <p class="text-lg mb-4 max-w-2xl mx-auto">{{ $diagnosa['hasil']['deskripsi'] ?? 'Tidak ada deskripsi tersedia' }}</p>
            
            <!-- Status Badge -->
            <div class="inline-block px-4 py-2 bg-white rounded-full shadow-sm">
                <span class="text-sm font-medium text-gray-700">
                    <i class="fas fa-calendar-alt mr-2"></i>
                    {{ date('d F Y, H:i') }}
                </span>
            </div>
        </div>
        
        <!-- Statistik -->
        @if(isset($diagnosa['jumlahGejala']))
        <div class="bg-white border border-gray-200 rounded-xl p-6 mb-6 shadow-sm">
            <h4 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                <i class="fas fa-chart-bar text-blue-600 mr-2"></i>
                Statistik Diagnosa
            </h4>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="text-center p-4 bg-blue-50 rounded-lg">
                    <div class="text-3xl font-bold text-blue-600 mb-2">{{ $diagnosa['jumlahGejala'] }}</div>
                    <p class="text-gray-600">Gejala Dipilih</p>
                </div>
                <div class="text-center p-4 bg-green-50 rounded-lg">
                    <div class="text-3xl font-bold text-green-600 mb-2">
                        @if($diagnosa['jumlahGejala'] == 0) 0%
                        @elseif($diagnosa['jumlahGejala'] == 1) 25%
                        @elseif($diagnosa['jumlahGejala'] == 2) 50%
                        @else 75%+
                        @endif
                    </div>
                    <p class="text-gray-600">Tingkat Keparahan</p>
                </div>
                <div class="text-center p-4 bg-purple-50 rounded-lg">
                    <div class="text-3xl font-bold text-purple-600 mb-2">
                        @if($diagnosa['jumlahGejala'] >= 3) Tinggi
                        @elseif($diagnosa['jumlahGejala'] >= 1) Sedang
                        @else Rendah
                        @endif
                    </div>
                    <p class="text-gray-600">Rekomendasi</p>
                </div>
            </div>
        </div>
        @endif
        
        <!-- Detail Gejala -->
        @if(isset($diagnosa['gejalaDipilih']) && $diagnosa['gejalaDipilih']->count() > 0)
        <div class="mb-8">
            <h4 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                <i class="fas fa-list-check text-blue-600 mr-2"></i>
                Gejala yang Dipilih
            </h4>
            <div class="space-y-3">
                @foreach($diagnosa['gejalaDipilih'] as $gejala)
                    <div class="bg-white border border-blue-100 rounded-xl p-4 hover:shadow-md transition-shadow duration-200">
                        <div class="flex items-start">
                            <div class="bg-blue-100 p-2 rounded-lg mr-3">
                                <i class="fas fa-check-circle text-blue-600"></i>
                            </div>
                            <div class="flex-1">
                                <div class="flex justify-between items-start">
                                    <div>
                                        <h5 class="font-medium text-gray-800">{{ $gejala->kode_gejala }}</h5>
                                        <p class="text-gray-600">{{ $gejala->nama_gejala }}</p>
                                    </div>
                                    <span class="text-xs bg-blue-100 text-blue-800 px-2 py-1 rounded">
                                        {{ $loop->iteration }}/{{ $diagnosa['jumlahGejala'] }}
                                    </span>
                                </div>
                                @if($gejala->deskripsi)
                                <p class="text-sm text-gray-500 mt-2 bg-gray-50 p-3 rounded-lg">{{ $gejala->deskripsi }}</p>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        @endif
        
        <!-- Rekomendasi -->
        <div class="bg-gradient-to-r from-blue-50 to-indigo-50 border border-blue-200 rounded-xl p-6 mb-8 shadow-sm">
            <h4 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                <i class="fas fa-lightbulb text-yellow-600 mr-2"></i>
                Rekomendasi & Saran
            </h4>
            <p class="text-gray-700 mb-4">{{ $diagnosa['hasil']['rekomendasi'] ?? 'Tidak ada rekomendasi tersedia' }}</p>
            
            <!-- Timeline Rekomendasi -->
            <div class="mt-8">
                <h5 class="font-medium text-gray-800 mb-4">Rencana Perbaikan Tidur:</h5>
                <div class="space-y-4">
                    <div class="flex items-start">
                        <div class="bg-blue-100 text-blue-800 rounded-full p-2 mr-4">
                            <i class="fas fa-calendar-check"></i>
                        </div>
                        <div class="flex-1">
                            <h6 class="font-medium text-gray-800">Minggu 1-2</h6>
                            <p class="text-gray-600 text-sm">Terapkan sleep hygiene dasar</p>
                        </div>
                    </div>
                    <div class="flex items-start">
                        <div class="bg-green-100 text-green-800 rounded-full p-2 mr-4">
                            <i class="fas fa-clipboard-list"></i>
                        </div>
                        <div class="flex-1">
                            <h6 class="font-medium text-gray-800">Minggu 3-4</h6>
                            <p class="text-gray-600 text-sm">Pantau pola tidur dan evaluasi</p>
                        </div>
                    </div>
                    <div class="flex items-start">
                        <div class="bg-purple-100 text-purple-800 rounded-full p-2 mr-4">
                            <i class="fas fa-user-md"></i>
                        </div>
                        <div class="flex-1">
                            <h6 class="font-medium text-gray-800">> 1 Bulan</h6>
                            <p class="text-gray-600 text-sm">Konsultasi dokter jika gejala berlanjut</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Tips Grid -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-6">
                <div class="bg-white p-4 rounded-lg border border-blue-100 shadow-sm hover:shadow-md transition-shadow">
                    <div class="text-blue-600 mb-2">
                        <i class="fas fa-moon text-xl"></i>
                    </div>
                    <h5 class="font-semibold text-gray-800 mb-2">Sleep Hygiene</h5>
                    <ul class="text-sm text-gray-600 space-y-1">
                        <li>• Tidur & bangun waktu konsisten</li>
                        <li>• Kamar gelap dan sejuk</li>
                        <li>• Hindari gadget sebelum tidur</li>
                    </ul>
                </div>
                
                <div class="bg-white p-4 rounded-lg border border-green-100 shadow-sm hover:shadow-md transition-shadow">
                    <div class="text-green-600 mb-2">
                        <i class="fas fa-apple-alt text-xl"></i>
                    </div>
                    <h5 class="font-semibold text-gray-800 mb-2">Hindari Stimulan</h5>
                    <ul class="text-sm text-gray-600 space-y-1">
                        <li>• Kurangi kafein sebelum tidur</li>
                        <li>• Hindari alkohol</li>
                        <li>• Makan malam ringan</li>
                    </ul>
                </div>
                
                <div class="bg-white p-4 rounded-lg border border-purple-100 shadow-sm hover:shadow-md transition-shadow">
                    <div class="text-purple-600 mb-2">
                        <i class="fas fa-user-md text-xl"></i>
                    </div>
                    <h5 class="font-semibold text-gray-800 mb-2">Konsultasi</h5>
                    <ul class="text-sm text-gray-600 space-y-1">
                        <li>• Jika gejala berlanjut >1 bulan</li>
                        <li>• Ganggu aktivitas sehari-hari</li>
                        <li>• Ada gejala fisik lain</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Tombol Aksi -->
    <div class="border-t pt-8">
        <h4 class="text-lg font-semibold text-gray-800 mb-4">Langkah Selanjutnya</h4>
        <div class="flex flex-wrap gap-4">
            <a href="{{ route('diagnosa.index') }}" 
               class="px-6 py-3 bg-gradient-to-r from-green-600 to-green-700 text-white rounded-lg hover:from-green-700 hover:to-green-800 transition-all duration-300 flex items-center shadow-md hover:shadow-lg">
                <i class="fas fa-redo mr-2"></i> Diagnosis Baru
            </a>
            
            @auth
            <a href="{{ route('diagnosa.riwayat') }}"
               class="px-6 py-3 bg-white border-2 border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 hover:border-blue-400 transition-all duration-300 flex items-center shadow-sm hover:shadow">
                <i class="fas fa-history mr-2"></i> Lihat Riwayat
            </a>
            @endauth
            
            <button onclick="window.print()"
                    class="px-6 py-3 bg-white border-2 border-blue-200 text-blue-700 rounded-lg hover:bg-blue-50 hover:border-blue-400 transition-all duration-300 flex items-center shadow-sm hover:shadow">
                <i class="fas fa-print mr-2"></i> Cetak Hasil
            </button>
            
            <!-- Tombol Kembali ke Dashboard -->
            <a href="{{ route('dashboard') }}"
               class="px-6 py-3 bg-white border-2 border-purple-200 text-purple-700 rounded-lg hover:bg-purple-50 hover:border-purple-400 transition-all duration-300 flex items-center shadow-sm hover:shadow">
                <i class="fas fa-home mr-2"></i> Dashboard
            </a>
        </div>
        
        <!-- Navigasi ke Riwayat -->
        @auth
        <div class="mt-6 pt-6 border-t border-gray-200">
            <div class="flex justify-between items-center">
                <div class="text-sm text-gray-600">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Selesai tahap diagnosa
                </div>
                <a href="{{ route('diagnosa.riwayat') }}"
                   class="px-5 py-2 bg-gradient-to-r from-blue-500 to-blue-600 text-white rounded-lg hover:from-blue-600 hover:to-blue-700 transition-all duration-300 flex items-center shadow-md hover:shadow-lg">
                    Lanjut ke Riwayat
                    <i class="fas fa-arrow-right ml-2"></i>
                </a>
            </div>
        </div>
        @endauth
    </div>
    
    <!-- Disclaimer -->
    <div class="mt-8 bg-gradient-to-r from-gray-50 to-gray-100 rounded-xl p-5 border border-gray-200 shadow-sm">
        <div class="flex">
            <i class="fas fa-exclamation-triangle text-gray-500 text-xl mt-1 mr-3"></i>
            <div>
                <h4 class="font-semibold text-gray-800 mb-1">Disclaimer Medis</h4>
                <p class="text-gray-600 text-sm">
                    Hasil diagnosa ini bersifat informatif dan edukatif. Tidak menggantikan diagnosis medis profesional. 
                    Jika mengalami masalah tidur serius, konsultasikan dengan dokter atau spesialis tidur.
                </p>
            </div>
        </div>
    </div>
</div>

<style>
/* Animasi fade-in untuk konten */
.fade-in {
    animation: fadeIn 0.6s ease-in-out;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}

/* Hover effect untuk cards */
.hover-lift {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.hover-lift:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
}

/* Smooth transition untuk semua tombol */
button, a {
    transition: all 0.3s ease;
}

/* Print styles */
@media print {
    .no-print {
        display: none !important;
    }
    
    body {
        background: white !important;
    }
}
</style>

<script>
// Fungsi untuk reset diagnosa
function resetDiagnosa() {
    if (confirm('Apakah Anda yakin ingin memulai diagnosa baru? Semua data akan direset.')) {
        window.location.href = '{{ route("diagnosa.index") }}';
    }
}

// Animasi saat halaman dimuat
document.addEventListener('DOMContentLoaded', function() {
    // Animate progress steps
    const steps = document.querySelectorAll('.flex.flex-col.items-center');
    steps.forEach((step, index) => {
        setTimeout(() => {
            step.style.opacity = '0';
            step.style.transform = 'translateY(10px)';
            step.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
            
            setTimeout(() => {
                step.style.opacity = '1';
                step.style.transform = 'translateY(0)';
            }, 100);
        }, index * 200);
    });
});
</script>
@endsection