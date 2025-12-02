@extends('layouts.app')

@section('title', 'Step 2 - Identifikasi Masalah')

@section('content')
<div class="max-w-4xl mx-auto">
    <!-- Progress Indicator -->
    <div class="mb-8">
        <div class="flex items-center justify-between mb-2">
            <!-- Step 1 (selesai) -->
            <div class="flex items-center">
                <div class="w-8 h-8 rounded-full bg-green-500 flex items-center justify-center mr-2">
                    <i class="fas fa-check text-white text-sm"></i>
                </div>
                <span class="text-gray-500">Skrining Awal</span>
            </div>
            <div class="flex-1 h-2 mx-4 bg-green-500"></div>
            
            <!-- Step 2 (active) -->
            <div class="flex items-center">
                <div class="w-8 h-8 rounded-full bg-blue-500 flex items-center justify-center mr-2">
                    <span class="text-white font-bold">2</span>
                </div>
                <span class="font-semibold">Identifikasi</span>
            </div>
            <div class="flex-1 h-2 mx-4 bg-gray-300"></div>
            
            <!-- Step 3 -->
            <div class="flex items-center">
                <div class="w-8 h-8 rounded-full bg-gray-300 flex items-center justify-center mr-2">
                    <span class="text-gray-500 font-bold">3</span>
                </div>
                <span class="text-gray-500">Gejala</span>
            </div>
            <div class="flex-1 h-2 mx-4 bg-gray-300"></div>
            
            <!-- Step 4 -->
            <div class="flex items-center">
                <div class="w-8 h-8 rounded-full bg-gray-300 flex items-center justify-center mr-2">
                    <span class="text-gray-500 font-bold">4</span>
                </div>
                <span class="text-gray-500">Hasil</span>
            </div>
        </div>
    </div>

    <!-- Question Card -->
    <div class="bg-white rounded-xl shadow-lg overflow-hidden mb-8">
        <!-- Header -->
        <div class="bg-gradient-to-r from-blue-500 to-blue-600 px-6 py-4">
            <h1 class="text-2xl font-bold text-white">Identifikasi Masalah</h1>
            <p class="text-blue-100">Pilih keluhan tidur yang paling dominan</p>
        </div>
        
        <!-- Question -->
        <div class="p-8">
            <div class="mb-8">
                <div class="flex items-start mb-4">
                    <div class="bg-blue-100 p-3 rounded-lg mr-4">
                        <i class="fas fa-bed text-blue-600 text-2xl"></i>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-gray-800 mb-2">
                            {{ $pertanyaan['pertanyaan'] ?? 'Masalah tidur apa yang paling dominan Anda alami?' }}
                        </h2>
                        <p class="text-gray-600">{{ $pertanyaan['keterangan'] ?? 'Pilih satu yang paling sering terjadi' }}</p>
                    </div>
                </div>
            </div>

            <!-- Answer Options -->
            <div class="space-y-6" id="answer-container">
                <!-- Opsi Kategori -->
                @foreach($pertanyaan['opsi'] ?? [] as $key => $value)
                <button type="button" 
                        onclick="submitAnswer('{{ $key }}')"
                        class="w-full p-6 bg-gradient-to-r from-gray-50 to-gray-100 border-2 border-gray-200 rounded-xl text-left hover:border-blue-500 hover:from-blue-50 hover:to-blue-100 transition-all duration-300 group cursor-pointer">
                    <div class="flex items-center">
                        <div class="mr-4">
                            <div class="w-12 h-12 rounded-full 
                                @if($loop->index % 5 == 0) bg-gradient-to-r from-blue-500 to-blue-600
                                @elseif($loop->index % 5 == 1) bg-gradient-to-r from-purple-500 to-purple-600
                                @elseif($loop->index % 5 == 2) bg-gradient-to-r from-green-500 to-green-600
                                @elseif($loop->index % 5 == 3) bg-gradient-to-r from-amber-500 to-amber-600
                                @else bg-gradient-to-r from-red-500 to-red-600
                                @endif flex items-center justify-center group-hover:scale-110 transition-transform">
                                <i class="fas fa-{{ $loop->iteration }} text-white text-xl"></i>
                            </div>
                        </div>
                        <div class="flex-1">
                            <h3 class="text-xl font-bold text-gray-800 mb-2">{{ $value }}</h3>
                            <p class="text-gray-600">Klik untuk memilih kategori ini</p>
                        </div>
                        <div class="ml-4">
                            <i class="fas fa-arrow-right 
                                @if($loop->index % 5 == 0) text-blue-500
                                @elseif($loop->index % 5 == 1) text-purple-500
                                @elseif($loop->index % 5 == 2) text-green-500
                                @elseif($loop->index % 5 == 3) text-amber-500
                                @else text-red-500
                                @endif text-xl group-hover:translate-x-2 transition-transform"></i>
                        </div>
                    </div>
                </button>
                @endforeach
                
                <!-- Jika tidak ada data dari controller, tampilkan default -->
                @if(!isset($pertanyaan['opsi']) || empty($pertanyaan['opsi']))
                <!-- Default options jika data tidak tersedia -->
                <button type="button" onclick="submitAnswer('sulit_mulai')"
                        class="w-full p-6 bg-gradient-to-r from-blue-50 to-blue-100 border-2 border-blue-200 rounded-xl text-left hover:border-blue-500 hover:from-blue-100 hover:to-blue-200 transition-all duration-300 group cursor-pointer">
                    <div class="flex items-center">
                        <div class="mr-4">
                            <div class="w-12 h-12 rounded-full bg-gradient-to-r from-blue-500 to-blue-600 flex items-center justify-center group-hover:scale-110 transition-transform">
                                <i class="fas fa-1 text-white text-xl"></i>
                            </div>
                        </div>
                        <div class="flex-1">
                            <h3 class="text-xl font-bold text-gray-800 mb-2">Sulit Memulai Tidur</h3>
                            <p class="text-gray-600">Kesulitan untuk tertidur di awal malam</p>
                        </div>
                        <div class="ml-4">
                            <i class="fas fa-arrow-right text-blue-500 text-xl group-hover:translate-x-2 transition-transform"></i>
                        </div>
                    </div>
                </button>
                
                <button type="button" onclick="submitAnswer('sering_terbangun')"
                        class="w-full p-6 bg-gradient-to-r from-purple-50 to-purple-100 border-2 border-purple-200 rounded-xl text-left hover:border-purple-500 hover:from-purple-100 hover:to-purple-200 transition-all duration-300 group cursor-pointer">
                    <div class="flex items-center">
                        <div class="mr-4">
                            <div class="w-12 h-12 rounded-full bg-gradient-to-r from-purple-500 to-purple-600 flex items-center justify-center group-hover:scale-110 transition-transform">
                                <i class="fas fa-2 text-white text-xl"></i>
                            </div>
                        </div>
                        <div class="flex-1">
                            <h3 class="text-xl font-bold text-gray-800 mb-2">Sering Terbangun</h3>
                            <p class="text-gray-600">Sering terbangun di tengah malam dan sulit tidur lagi</p>
                        </div>
                        <div class="ml-4">
                            <i class="fas fa-arrow-right text-purple-500 text-xl group-hover:translate-x-2 transition-transform"></i>
                        </div>
                    </div>
                </button>
                
                <button type="button" onclick="submitAnswer('bangun_awal')"
                        class="w-full p-6 bg-gradient-to-r from-green-50 to-green-100 border-2 border-green-200 rounded-xl text-left hover:border-green-500 hover:from-green-100 hover:to-green-200 transition-all duration-300 group cursor-pointer">
                    <div class="flex items-center">
                        <div class="mr-4">
                            <div class="w-12 h-12 rounded-full bg-gradient-to-r from-green-500 to-green-600 flex items-center justify-center group-hover:scale-110 transition-transform">
                                <i class="fas fa-3 text-white text-xl"></i>
                            </div>
                        </div>
                        <div class="flex-1">
                            <h3 class="text-xl font-bold text-gray-800 mb-2">Bangun Terlalu Awal</h3>
                            <p class="text-gray-600">Bangun jauh sebelum waktunya dan tidak bisa tidur lagi</p>
                        </div>
                        <div class="ml-4">
                            <i class="fas fa-arrow-right text-green-500 text-xl group-hover:translate-x-2 transition-transform"></i>
                        </div>
                    </div>
                </button>
                
                <button type="button" onclick="submitAnswer('kualitas_buruk')"
                        class="w-full p-6 bg-gradient-to-r from-amber-50 to-amber-100 border-2 border-amber-200 rounded-xl text-left hover:border-amber-500 hover:from-amber-100 hover:to-amber-200 transition-all duration-300 group cursor-pointer">
                    <div class="flex items-center">
                        <div class="mr-4">
                            <div class="w-12 h-12 rounded-full bg-gradient-to-r from-amber-500 to-amber-600 flex items-center justify-center group-hover:scale-110 transition-transform">
                                <i class="fas fa-4 text-white text-xl"></i>
                            </div>
                        </div>
                        <div class="flex-1">
                            <h3 class="text-xl font-bold text-gray-800 mb-2">Kualitas Tidur Buruk</h3>
                            <p class="text-gray-600">Tidur tidak nyenyak atau tidak merasa segar saat bangun</p>
                        </div>
                        <div class="ml-4">
                            <i class="fas fa-arrow-right text-amber-500 text-xl group-hover:translate-x-2 transition-transform"></i>
                        </div>
                    </div>
                </button>
                
                <button type="button" onclick="submitAnswer('kelelahan')"
                        class="w-full p-6 bg-gradient-to-r from-red-50 to-red-100 border-2 border-red-200 rounded-xl text-left hover:border-red-500 hover:from-red-100 hover:to-red-200 transition-all duration-300 group cursor-pointer">
                    <div class="flex items-center">
                        <div class="mr-4">
                            <div class="w-12 h-12 rounded-full bg-gradient-to-r from-red-500 to-red-600 flex items-center justify-center group-hover:scale-110 transition-transform">
                                <i class="fas fa-5 text-white text-xl"></i>
                            </div>
                        </div>
                        <div class="flex-1">
                            <h3 class="text-xl font-bold text-gray-800 mb-2">Kelelahan Siang Hari</h3>
                            <p class="text-gray-600">Mudah lelah, mengantuk, atau tidak bertenaga di siang hari</p>
                        </div>
                        <div class="ml-4">
                            <i class="fas fa-arrow-right text-red-500 text-xl group-hover:translate-x-2 transition-transform"></i>
                        </div>
                    </div>
                </button>
                @endif
                
                <!-- FORM TERSEMBUNYI untuk fallback -->
                <form id="fallback-form" method="POST" action="{{ route('diagnosa.proses-step') }}" class="hidden">
                    @csrf
                    <input type="hidden" name="step" value="2">
                    <input type="hidden" name="data[kategori]" id="fallback-kategori" value="">
                </form>
            </div>
        </div>
        
        <!-- Footer -->
        <div class="px-8 py-4 bg-gray-50 border-t">
            <div class="flex justify-between items-center">
                <a href="{{ route('diagnosa.step', ['step' => 1]) }}" 
                   class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition flex items-center cursor-pointer">
                    <i class="fas fa-arrow-left mr-2"></i>Kembali ke Step 1
                </a>
                
                <div class="text-sm text-gray-500">
                    <i class="fas fa-info-circle mr-2"></i>Pilih salah satu keluhan di atas
                </div>
            </div>
        </div>
    </div>
    
    <!-- Info Box -->
    <div class="bg-blue-50 border border-blue-200 rounded-xl p-6">
        <h3 class="text-lg font-bold text-blue-800 mb-3 flex items-center">
            <i class="fas fa-lightbulb mr-2"></i> Mengapa ini penting?
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="flex items-start">
                <div class="bg-white p-2 rounded-lg mr-3 shadow">
                    <i class="fas fa-bullseye text-blue-600"></i>
                </div>
                <div>
                    <h4 class="font-semibold text-gray-800">Diagnosa Lebih Akurat</h4>
                    <p class="text-sm text-gray-600">Pemilihan kategori membantu sistem memberikan analisis yang lebih tepat</p>
                </div>
            </div>
            <div class="flex items-start">
                <div class="bg-white p-2 rounded-lg mr-3 shadow">
                    <i class="fas fa-clipboard-check text-blue-600"></i>
                </div>
                <div>
                    <h4 class="font-semibold text-gray-800">Rekomendasi Tepat</h4>
                    <p class="text-sm text-gray-600">Rekomendasi penanganan akan disesuaikan dengan jenis masalah tidur Anda</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- LOADING OVERLAY (SAMA DENGAN STEP 1) -->
<div id="loading-overlay" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
    <div class="bg-white p-8 rounded-xl shadow-2xl text-center max-w-sm mx-4">
        <div class="inline-block animate-spin rounded-full h-16 w-16 border-t-4 border-b-4 border-blue-500 mb-4"></div>
        <h3 class="text-xl font-bold text-gray-800 mb-2">Memproses Pilihan</h3>
        <p class="text-gray-600 mb-4">Mengarahkan ke step berikutnya...</p>
        <div class="w-full bg-gray-200 rounded-full h-2">
            <div id="loading-progress" class="bg-blue-500 h-2 rounded-full w-0 transition-all duration-300"></div>
        </div>
    </div>
</div>

<!-- JavaScript untuk AJAX -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('Step 2 loaded dengan AJAX');
    
    // Tambahkan style untuk animasi
    const style = document.createElement('style');
    style.textContent = `
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        .animate-spin {
            animation: spin 1s linear infinite;
        }
        
        /* Efek hover yang jelas */
        #answer-container button:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }
        
        /* Loading bar animation */
        @keyframes loading-bar {
            0% { width: 0%; }
            50% { width: 70%; }
            100% { width: 100%; }
        }
        
        /* Smooth transitions */
        * {
            transition: all 0.3s ease;
        }
        
        /* Pastikan cursor pointer */
        button, a {
            cursor: pointer !important;
        }
        
        /* Disabled state */
        button:disabled {
            opacity: 0.7;
            cursor: not-allowed !important;
        }
        
        /* Gradient untuk icon */
        .bg-gradient-blue { background-image: linear-gradient(to right, #3b82f6, #60a5fa); }
        .bg-gradient-purple { background-image: linear-gradient(to right, #8b5cf6, #a78bfa); }
        .bg-gradient-green { background-image: linear-gradient(to right, #10b981, #34d399); }
        .bg-gradient-amber { background-image: linear-gradient(to right, #f59e0b, #fbbf24); }
        .bg-gradient-red { background-image: linear-gradient(to right, #ef4444, #f87171); }
    `;
    document.head.appendChild(style);
});

// Fungsi utama untuk submit jawaban via AJAX
async function submitAnswer(kategori) {
    // Ambil semua tombol dan nonaktifkan sementara
    const buttons = document.querySelectorAll('#answer-container button');
    buttons.forEach(btn => btn.disabled = true);
    
    // Tampilkan loading overlay
    const loadingOverlay = document.getElementById('loading-overlay');
    const loadingProgress = document.getElementById('loading-progress');
    loadingOverlay.classList.remove('hidden');
    
    // Animasikan progress bar
    let progress = 0;
    const progressInterval = setInterval(() => {
        progress += 10;
        if (progress > 90) progress = 90; // Max 90% sampai response datang
        loadingProgress.style.width = `${progress}%`;
    }, 200);
    
    try {
        // Kirim request AJAX ke server
        const response = await fetch('{{ route("diagnosa.proses-step") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({
                step: 2,
                data: { kategori: kategori }
            })
        });

        // Selesaikan progress bar
        clearInterval(progressInterval);
        loadingProgress.style.width = '100%';
        
        // Tunggu sebentar untuk efek visual
        await new Promise(resolve => setTimeout(resolve, 300));
        
        // Parse response
        const result = await response.json();
        
        if (result.success) {
            if (result.redirect) {
                // Redirect ke halaman berikutnya
                console.log('Redirect ke:', result.redirect);
                window.location.href = result.redirect;
            } else {
                // Fallback jika tidak ada redirect
                console.warn('Tidak ada redirect URL, menggunakan fallback');
                document.getElementById('fallback-kategori').value = kategori;
                document.getElementById('fallback-form').submit();
            }
        } else {
            // Tampilkan error
            showToast('Terjadi kesalahan: ' + (result.message || 'Tidak diketahui'), 'error');
            resetUI();
        }
        
    } catch (error) {
        console.error('Error:', error);
        
        // Fallback ke form biasa jika AJAX gagal
        console.log('AJAX gagal, menggunakan form fallback');
        showToast('Koneksi bermasalah, menggunakan mode standar...', 'error');
        
        setTimeout(() => {
            document.getElementById('fallback-kategori').value = kategori;
            document.getElementById('fallback-form').submit();
        }, 1000);
        
    } finally {
        // Reset UI jika masih di halaman ini
        setTimeout(resetUI, 1000);
    }
}

// Fungsi reset UI
function resetUI() {
    const loadingOverlay = document.getElementById('loading-overlay');
    const buttons = document.querySelectorAll('#answer-container button');
    
    loadingOverlay.classList.add('hidden');
    buttons.forEach(btn => btn.disabled = false);
    document.getElementById('loading-progress').style.width = '0%';
}

// Keyboard shortcuts
document.addEventListener('keydown', function(e) {
    if (e.key === '1') submitAnswer('sulit_mulai');
    else if (e.key === '2') submitAnswer('sering_terbangun');
    else if (e.key === '3') submitAnswer('bangun_awal');
    else if (e.key === '4') submitAnswer('kualitas_buruk');
    else if (e.key === '5') submitAnswer('kelelahan');
});

// Toast notification untuk feedback
function showToast(message, type = 'info') {
    // Hapus toast sebelumnya jika ada
    const existingToast = document.querySelector('.toast-notification');
    if (existingToast) {
        existingToast.remove();
    }
    
    const toast = document.createElement('div');
    toast.className = `toast-notification fixed top-4 right-4 px-6 py-3 rounded-lg shadow-lg z-50 transform translate-x-full transition-transform duration-300 ${type === 'error' ? 'bg-red-100 border-l-4 border-red-500 text-red-700' : 'bg-green-100 border-l-4 border-green-500 text-green-700'}`;
    toast.innerHTML = `
        <div class="flex items-center">
            <i class="fas ${type === 'error' ? 'fa-exclamation-circle' : 'fa-check-circle'} mr-3"></i>
            <span>${message}</span>
        </div>
    `;
    document.body.appendChild(toast);
    
    // Animate in
    setTimeout(() => {
        toast.style.transform = 'translateX(0)';
    }, 10);
    
    // Animate out setelah 3 detik
    setTimeout(() => {
        toast.style.transform = 'translateX(100%)';
        setTimeout(() => {
            if (toast.parentNode) {
                document.body.removeChild(toast);
            }
        }, 300);
    }, 3000);
}
</script>
@endsection