@extends('layouts.app')

@section('title', 'Step 3 - Gejala Spesifik')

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
            
            <!-- Step 2 (selesai) -->
            <div class="flex items-center">
                <div class="w-8 h-8 rounded-full bg-green-500 flex items-center justify-center mr-2">
                    <i class="fas fa-check text-white text-sm"></i>
                </div>
                <span class="text-gray-500">Identifikasi</span>
            </div>
            <div class="flex-1 h-2 mx-4 bg-green-500"></div>
            
            <!-- Step 3 (active) -->
            <div class="flex items-center">
                <div class="w-8 h-8 rounded-full bg-blue-500 flex items-center justify-center mr-2">
                    <span class="text-white font-bold">3</span>
                </div>
                <span class="font-semibold">Gejala</span>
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
        <div class="bg-gradient-to-r from-green-500 to-green-600 px-6 py-4">
            <h1 class="text-2xl font-bold text-white">Gejala Spesifik</h1>
            <p class="text-green-100">Pilih gejala yang sesuai dengan kondisi Anda</p>
        </div>
        
        <!-- Content -->
        <div class="p-8">
            <!-- Header Step -->
            <div class="flex items-center mb-8">
                <div class="bg-green-100 p-3 rounded-xl mr-4">
                    <i class="fas fa-clipboard-list text-green-600 text-2xl"></i>
                </div>
                <div>
                    <h2 class="text-2xl font-bold text-gray-800">Gejala Spesifik</h2>
                    <p class="text-gray-600">Pilih gejala yang sesuai dengan kondisi Anda</p>
                </div>
            </div>

            <!-- Instruksi -->
            <div class="mb-6">
                <div class="bg-green-50 rounded-xl p-5 mb-4 border-l-4 border-green-400">
                    <div class="flex items-start">
                        <div class="mr-3 mt-1">
                            <i class="fas fa-info-circle text-green-500 text-lg"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-gray-800 mb-1">Petunjuk Pengisian</h3>
                            <p class="text-gray-600 text-sm">Centang semua gejala yang Anda alami dalam 2 minggu terakhir. 
                            Semakin banyak gejala yang dipilih, semakin akurat diagnosanya.</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Kategori Info -->
            @if(isset($kategori))
            <div class="mb-6">
                <div class="bg-blue-50 rounded-xl p-4 border border-blue-200">
                    <div class="flex items-center">
                        <div class="bg-blue-100 p-2 rounded-lg mr-3">
                            <i class="fas fa-tag text-blue-600"></i>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Kategori yang dipilih:</p>
                            <p class="font-bold text-blue-700">
                                @if($kategori == 'sulit_mulai') Sulit Memulai Tidur
                                @elseif($kategori == 'sering_terbangun') Sering Terbangun
                                @elseif($kategori == 'bangun_awal') Bangun Terlalu Awal
                                @elseif($kategori == 'kualitas_buruk') Kualitas Tidur Buruk
                                @elseif($kategori == 'kelelahan') Kelelahan Siang Hari
                                @elseif($kategori == 'tidak_yakin') Tidak Yakin
                                @else {{ $kategori }}
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            @endif
            
            <!-- Daftar Gejala -->
            <div class="space-y-4 mb-8" id="gejala-container">
                @forelse($gejala as $gejalaItem)
                    <div class="border-2 border-gray-200 rounded-xl p-5 hover:border-green-500 transition-all duration-300 gejala-item cursor-pointer">
                        <div class="flex items-start">
                            <div class="flex items-center h-5 mr-4">
                                <input type="checkbox" 
                                       id="gejala-{{ $gejalaItem->id_gejala }}" 
                                       value="{{ $gejalaItem->id_gejala }}"
                                       class="w-5 h-5 text-green-600 border-gray-300 rounded focus:ring-green-500 gejala-checkbox">
                            </div>
                            <div class="flex-1">
                                <label for="gejala-{{ $gejalaItem->id_gejala }}" class="cursor-pointer">
                                    <div class="flex justify-between items-start">
                                        <div>
                                            <h4 class="font-bold text-lg text-gray-800">
                                                {{ $gejalaItem->kode_gejala }} – {{ $gejalaItem->nama_gejala }}
                                            </h4>
                                            <p class="text-gray-600 mt-1 text-sm">{{ $gejalaItem->deskripsi }}</p>
                                        </div>
                                        <!-- PERBAIKAN DISINI -->
                                        <span class="bg-blue-100 text-blue-800 text-xs font-semibold px-3 py-1 rounded-full ml-2 whitespace-nowrap">
                                            @if($gejalaItem->kode_gejala == 'G01') Sulit Tidur
                                            @elseif($gejalaItem->kode_gejala == 'G02') Sering Terbangun
                                            @elseif($gejalaItem->kode_gejala == 'G03') Bangun Terlalu Awal
                                            @elseif($gejalaItem->kode_gejala == 'G04') Kualitas Tidur Buruk
                                            @elseif($gejalaItem->kode_gejala == 'G05') Kelelahan Siang
                                            @else Gejala Umum
                                            @endif
                                        </span>
                                    </div>
                                </label>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="border-2 border-gray-200 rounded-xl p-8 text-center">
                        <i class="fas fa-exclamation-circle text-gray-400 text-4xl mb-4"></i>
                        <h4 class="text-lg font-semibold text-gray-600 mb-2">Tidak ada gejala ditemukan</h4>
                        <p class="text-gray-500 mb-4">Silakan pilih kategori lain atau hubungi administrator</p>
                        <a href="{{ route('diagnosa.step', ['step' => 2]) }}" 
                           class="inline-flex items-center px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition">
                            <i class="fas fa-arrow-left mr-2"></i> Kembali ke Step 2
                        </a>
                    </div>
                @endforelse
            </div>

            <!-- Counter Gejala -->
            <div class="mb-6">
                <div class="flex items-center justify-between bg-gray-50 rounded-xl p-4 border">
                    <div class="flex items-center">
                        <div class="bg-green-100 p-2 rounded-lg mr-3">
                            <i class="fas fa-check-circle text-green-500 text-xl"></i>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Gejala yang dipilih:</p>
                            <p id="counter-gejala" class="font-bold text-lg text-gray-800">0 gejala</p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-3">
                        <button onclick="resetPilihanGejala()"
                                class="text-sm text-red-600 hover:text-red-800 flex items-center transition">
                            <i class="fas fa-trash-alt mr-1"></i> Reset
                        </button>
                        <div class="text-sm text-gray-500">
                            <i class="fas fa-info-circle mr-1"></i>
                            <span id="counter-percentage">0%</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tombol Navigasi -->
            <div class="flex justify-between items-center pt-6 border-t">
                <button onclick="kembaliKeStep2()"
                        class="px-5 py-2.5 border-2 border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition flex items-center">
                    <i class="fas fa-arrow-left mr-2"></i> Kembali
                </button>
                
                <button id="submitButton"
                        onclick="kirimGejala()"
                        disabled
                        class="px-6 py-3 bg-gray-300 text-gray-500 rounded-lg transition flex items-center cursor-not-allowed">
                    Lihat Hasil Diagnosa <i class="fas fa-stethoscope ml-2"></i>
                </button>
            </div>
        </div>
        
        <!-- Footer -->
        <div class="px-8 py-4 bg-gray-50 border-t">
            <div class="text-sm text-gray-500 flex items-center">
                <i class="fas fa-lightbulb mr-2 text-yellow-500"></i>
                <span>Pilih minimal 1 gejala untuk melanjutkan ke hasil diagnosa</span>
            </div>
        </div>
    </div>
    
    <!-- Info Box -->
    <div class="bg-green-50 border border-green-200 rounded-xl p-6">
        <h3 class="text-lg font-bold text-green-800 mb-3 flex items-center">
            <i class="fas fa-chart-line mr-2"></i> Tingkat Keparahan
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="flex items-start">
                <div class="bg-white p-2 rounded-lg mr-3 shadow">
                    <i class="fas fa-thermometer-quarter text-green-600"></i>
                </div>
                <div>
                    <h4 class="font-semibold text-gray-800">1-2 Gejala</h4>
                    <p class="text-sm text-gray-600">Insomnia Ringan</p>
                </div>
            </div>
            <div class="flex items-start">
                <div class="bg-white p-2 rounded-lg mr-3 shadow">
                    <i class="fas fa-thermometer-half text-yellow-600"></i>
                </div>
                <div>
                    <h4 class="font-semibold text-gray-800">3-4 Gejala</h4>
                    <p class="text-sm text-gray-600">Insomnia Sedang</p>
                </div>
            </div>
            <div class="flex items-start">
                <div class="bg-white p-2 rounded-lg mr-3 shadow">
                    <i class="fas fa-thermometer-full text-red-600"></i>
                </div>
                <div>
                    <h4 class="font-semibold text-gray-800">5+ Gejala</h4>
                    <p class="text-sm text-gray-600">Insomnia Berat</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- LOADING OVERLAY (SAMA DENGAN STEP 1 & 2) -->
<div id="loading-overlay" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
    <div class="bg-white p-8 rounded-xl shadow-2xl text-center max-w-sm mx-4">
        <div class="inline-block animate-spin rounded-full h-16 w-16 border-t-4 border-b-4 border-green-500 mb-4"></div>
        <h3 class="text-xl font-bold text-gray-800 mb-2">Menganalisis Gejala</h3>
        <p class="text-gray-600 mb-4">Sedang menghitung hasil diagnosa...</p>
        <div class="w-full bg-gray-200 rounded-full h-2">
            <div id="loading-progress" class="bg-green-500 h-2 rounded-full w-0 transition-all duration-300"></div>
        </div>
    </div>
</div>

<!-- FORM TERSEMBUNYI untuk fallback -->
<form id="fallback-form" method="POST" action="{{ route('diagnosa.proses-step') }}" class="hidden">
    @csrf
    <input type="hidden" name="step" value="3">
    <input type="hidden" name="data[gejala]" id="fallback-gejala" value="">
    <input type="hidden" name="data[kategori]" value="{{ $kategori ?? '' }}">
</form>

<!-- JavaScript untuk AJAX -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('Step 3 loaded dengan AJAX');
    
    // Initialize counter
    updateCounter();
    
    // Add event listeners untuk gejala item
    document.querySelectorAll('.gejala-item').forEach(item => {
        const checkbox = item.querySelector('.gejala-checkbox');
        
        // Klik pada item untuk toggle checkbox
        item.addEventListener('click', function(e) {
            if (e.target !== checkbox && !e.target.closest('label')) {
                checkbox.checked = !checkbox.checked;
                checkbox.dispatchEvent(new Event('change'));
            }
        });
        
        // Perubahan checkbox
        checkbox.addEventListener('change', function() {
            if (this.checked) {
                item.classList.add('border-green-500', 'bg-green-50');
            } else {
                item.classList.remove('border-green-500', 'bg-green-50');
            }
            updateCounter();
        });
    });
});

// Fungsi untuk reset pilihan
function resetPilihanGejala() {
    document.querySelectorAll('.gejala-checkbox:checked').forEach(checkbox => {
        checkbox.checked = false;
        checkbox.dispatchEvent(new Event('change'));
    });
    updateCounter();
}

// Fungsi untuk update counter
function updateCounter() {
    const selectedCount = document.querySelectorAll('.gejala-checkbox:checked').length;
    const totalCount = document.querySelectorAll('.gejala-checkbox').length;
    const counterElement = document.getElementById('counter-gejala');
    const percentageElement = document.getElementById('counter-percentage');
    const submitButton = document.getElementById('submitButton');
    
    // Update counter text
    counterElement.textContent = selectedCount + ' gejala dipilih';
    
    // Update percentage
    const percentage = totalCount > 0 ? Math.round((selectedCount / totalCount) * 100) : 0;
    percentageElement.textContent = percentage + '%';
    
    // Aktifkan/tidak tombol submit
    if (selectedCount > 0) {
        submitButton.disabled = false;
        submitButton.classList.remove('bg-gray-300', 'text-gray-500', 'cursor-not-allowed');
        submitButton.classList.add('bg-green-600', 'text-white', 'hover:bg-green-700', 'cursor-pointer');
        submitButton.innerHTML = `Lihat Hasil Diagnosa (${selectedCount}) <i class="fas fa-stethoscope ml-2"></i>`;
    } else {
        submitButton.disabled = true;
        submitButton.classList.remove('bg-green-600', 'text-white', 'hover:bg-green-700', 'cursor-pointer');
        submitButton.classList.add('bg-gray-300', 'text-gray-500', 'cursor-not-allowed');
        submitButton.innerHTML = 'Lihat Hasil Diagnosa <i class="fas fa-stethoscope ml-2"></i>';
    }
}

// Fungsi untuk kembali ke step 2
function kembaliKeStep2() {
    window.location.href = '{{ route("diagnosa.step", ["step" => 2]) }}';
}

// Fungsi untuk kirim gejala via AJAX
async function kirimGejala() {
    // Ambil gejala yang dipilih
    const selectedGejala = [];
    document.querySelectorAll('.gejala-checkbox:checked').forEach(checkbox => {
        selectedGejala.push(checkbox.value);
    });
    
    // Validasi
    if (selectedGejala.length === 0) {
        showToast('Pilih setidaknya satu gejala untuk melanjutkan.', 'error');
        return;
    }
    
    // Ambil semua tombol dan nonaktifkan sementara
    const buttons = document.querySelectorAll('#submitButton, button[onclick*="kembaliKeStep2"]');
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
                step: 3,
                data: { 
                    gejala: selectedGejala,
                    kategori: '{{ $kategori ?? "" }}'
                }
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
                // Redirect ke halaman hasil
                console.log('Redirect ke:', result.redirect);
                showToast('Diagnosa berhasil! Mengarahkan ke hasil...', 'success');
                setTimeout(() => {
                    window.location.href = result.redirect;
                }, 1000);
            } else {
                // Fallback jika tidak ada redirect
                console.warn('Tidak ada redirect URL, menggunakan fallback');
                document.getElementById('fallback-gejala').value = JSON.stringify(selectedGejala);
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
            document.getElementById('fallback-gejala').value = JSON.stringify(selectedGejala);
            document.getElementById('fallback-form').submit();
        }, 1000);
        
    } finally {
        // Reset UI jika masih di halaman ini
        setTimeout(resetUI, 2000);
    }
}

// Fungsi reset UI
function resetUI() {
    const loadingOverlay = document.getElementById('loading-overlay');
    const buttons = document.querySelectorAll('#submitButton, button[onclick*="kembaliKeStep2"]');
    
    loadingOverlay.classList.add('hidden');
    buttons.forEach(btn => btn.disabled = false);
    document.getElementById('loading-progress').style.width = '0%';
}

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