<!-- resources/views/diagnosa/partials/step1.blade.php -->
@extends('layouts.app')

@section('title', 'Step 1 - Skrining Awal')

@section('content')
<div class="max-w-4xl mx-auto">
    <!-- Progress Indicator -->
    <div class="mb-8">
        <div class="flex items-center justify-between mb-2">
            <div class="flex items-center">
                <div class="w-8 h-8 rounded-full bg-blue-500 flex items-center justify-center mr-2">
                    <span class="text-white font-bold">1</span>
                </div>
                <span class="font-semibold">Skrining Awal</span>
            </div>
            <div class="flex-1 h-2 mx-4 bg-gray-300"></div>
            <div class="flex items-center">
                <div class="w-8 h-8 rounded-full bg-gray-300 flex items-center justify-center mr-2">
                    <span class="text-gray-500 font-bold">2</span>
                </div>
                <span class="text-gray-500">Identifikasi</span>
            </div>
            <div class="flex-1 h-2 mx-4 bg-gray-300"></div>
            <div class="flex items-center">
                <div class="w-8 h-8 rounded-full bg-gray-300 flex items-center justify-center mr-2">
                    <span class="text-gray-500 font-bold">3</span>
                </div>
                <span class="text-gray-500">Gejala</span>
            </div>
            <div class="flex-1 h-2 mx-4 bg-gray-300"></div>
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
            <h1 class="text-2xl font-bold text-white">Skrining Awal</h1>
            <p class="text-blue-100">Pertanyaan sederhana untuk memulai diagnosa</p>
        </div>
        
        <!-- Question -->
        <div class="p-8">
            <div class="mb-8">
                <div class="flex items-start mb-4">
                    <div class="bg-blue-100 p-3 rounded-lg mr-4">
                        <i class="fas fa-question-circle text-blue-600 text-2xl"></i>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-gray-800 mb-2">
                            Apakah Anda mengalami kesulitan tidur dalam seminggu terakhir?
                        </h2>
                        <p class="text-gray-600">Pertanyaan awal untuk skrining insomnia</p>
                    </div>
                </div>
            </div>

            <!-- Answer Options -->
            <div class="space-y-6" id="answer-container">
                <!-- YA Option -->
                <div class="block">
                    <button type="button" onclick="submitAnswer('ya')"
                            class="w-full p-6 bg-gradient-to-r from-green-50 to-green-100 border-2 border-green-200 rounded-xl text-left hover:border-green-500 hover:from-green-100 hover:to-green-200 transition-all duration-300 group cursor-pointer">
                        <div class="flex items-center">
                            <div class="mr-4">
                                <div class="w-12 h-12 rounded-full bg-green-500 flex items-center justify-center group-hover:scale-110 transition-transform">
                                    <i class="fas fa-check text-white text-xl"></i>
                                </div>
                            </div>
                            <div class="flex-1">
                                <h3 class="text-xl font-bold text-gray-800 mb-2">Ya</h3>
                                <p class="text-gray-600">Saya mengalami kesulitan tidur dalam 7 hari terakhir</p>
                            </div>
                            <div class="ml-4">
                                <i class="fas fa-arrow-right text-green-500 text-xl group-hover:translate-x-2 transition-transform"></i>
                            </div>
                        </div>
                    </button>
                </div>

                <!-- TIDAK Option -->
                <div class="block">
                    <button type="button" onclick="submitAnswer('tidak')"
                            class="w-full p-6 bg-gradient-to-r from-red-50 to-red-100 border-2 border-red-200 rounded-xl text-left hover:border-red-500 hover:from-red-100 hover:to-red-200 transition-all duration-300 group cursor-pointer">
                        <div class="flex items-center">
                            <div class="mr-4">
                                <div class="w-12 h-12 rounded-full bg-red-500 flex items-center justify-center group-hover:scale-110 transition-transform">
                                    <i class="fas fa-times text-white text-xl"></i>
                                </div>
                            </div>
                            <div class="flex-1">
                                <h3 class="text-xl font-bold text-gray-800 mb-2">Tidak</h3>
                                <p class="text-gray-600">Tidur saya baik-baik saja minggu ini</p>
                            </div>
                            <div class="ml-4">
                                <i class="fas fa-flag-checkered text-red-500 text-xl group-hover:scale-110 transition-transform"></i>
                            </div>
                        </div>
                    </button>
                </div>
                
                <!-- FORM TERSEMBUNYI untuk fallback jika JavaScript disabled -->
                <form id="fallback-form" method="POST" action="{{ route('diagnosa.proses-step') }}" class="hidden">
                    @csrf
                    <input type="hidden" name="step" value="1">
                    <input type="hidden" name="data[jawaban]" id="fallback-jawaban" value="">
                </form>
            </div>
        </div>
        
        <!-- Footer -->
        <div class="px-8 py-4 bg-gray-50 border-t">
            <div class="flex justify-between items-center">
                <a href="{{ route('diagnosa.index') }}" 
                   class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition flex items-center cursor-pointer">
                    <i class="fas fa-arrow-left mr-2"></i>Kembali
                </a>
                
                <div class="text-sm text-gray-500">
                    <i class="fas fa-info-circle mr-2"></i>Pilih salah satu jawaban di atas
                </div>
            </div>
        </div>
    </div>
    
    <!-- Instructions -->
    <div class="bg-blue-50 border border-blue-200 rounded-xl p-6">
        <h3 class="text-lg font-bold text-blue-800 mb-3 flex items-center">
            <i class="fas fa-lightbulb mr-2"></i> Cara Menjawab
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="flex items-start">
                <div class="bg-white p-2 rounded-lg mr-3 shadow">
                    <i class="fas fa-mouse-pointer text-blue-600"></i>
                </div>
                <div>
                    <h4 class="font-semibold text-gray-800">Klik Tombol</h4>
                    <p class="text-sm text-gray-600">Klik tombol "Ya" atau "Tidak"</p>
                </div>
            </div>
            <div class="flex items-start">
                <div class="bg-white p-2 rounded-lg mr-3 shadow">
                    <i class="fas fa-spinner text-blue-600"></i>
                </div>
                <div>
                    <h4 class="font-semibold text-gray-800">Tunggu Proses</h4>
                    <p class="text-sm text-gray-600">Sistem akan memproses jawaban</p>
                </div>
            </div>
            <div class="flex items-start">
                <div class="bg-white p-2 rounded-lg mr-3 shadow">
                    <i class="fas fa-arrow-right text-blue-600"></i>
                </div>
                <div>
                    <h4 class="font-semibold text-gray-800">Lanjut</h4>
                    <p class="text-sm text-gray-600">Anda akan diarahkan ke step berikutnya</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- LOADING OVERLAY -->
<div id="loading-overlay" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
    <div class="bg-white p-8 rounded-xl shadow-2xl text-center max-w-sm mx-4">
        <div class="inline-block animate-spin rounded-full h-16 w-16 border-t-4 border-b-4 border-blue-500 mb-4"></div>
        <h3 class="text-xl font-bold text-gray-800 mb-2">Memproses Jawaban</h3>
        <p class="text-gray-600 mb-4">Mohon tunggu sebentar...</p>
        <div class="w-full bg-gray-200 rounded-full h-2">
            <div id="loading-progress" class="bg-blue-500 h-2 rounded-full w-0 transition-all duration-300"></div>
        </div>
    </div>
</div>

<!-- JavaScript untuk AJAX dan loading yang lebih smooth -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('Step 1 loaded dengan AJAX');
    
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
    `;
    document.head.appendChild(style);
});

// Fungsi utama untuk submit jawaban via AJAX
async function submitAnswer(jawaban) {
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
                step: 1,
                data: { jawaban: jawaban }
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
                document.getElementById('fallback-jawaban').value = jawaban;
                document.getElementById('fallback-form').submit();
            }
        } else {
            // Tampilkan error
            alert('Terjadi kesalahan: ' + (result.message || 'Tidak diketahui'));
            resetUI();
        }
        
    } catch (error) {
        console.error('Error:', error);
        
        // Fallback ke form biasa jika AJAX gagal
        console.log('AJAX gagal, menggunakan form fallback');
        document.getElementById('fallback-jawaban').value = jawaban;
        document.getElementById('fallback-form').submit();
        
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

// Keyboard shortcuts (tetap berfungsi)
document.addEventListener('keydown', function(e) {
    if (e.key === '1' || e.key === 'y' || e.key === 'Y') {
        submitAnswer('ya');
    } else if (e.key === '2' || e.key === 'n' || e.key === 'N') {
        submitAnswer('tidak');
    }
});

// Toast notification untuk feedback
function showToast(message, type = 'info') {
    const toast = document.createElement('div');
    toast.className = `fixed top-4 right-4 px-6 py-3 rounded-lg shadow-lg z-50 transform translate-x-full transition-transform ${type === 'error' ? 'bg-red-100 border-l-4 border-red-500 text-red-700' : 'bg-green-100 border-l-4 border-green-500 text-green-700'}`;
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