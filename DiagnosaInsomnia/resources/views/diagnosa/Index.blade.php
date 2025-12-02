@extends('layouts.app')

@section('title', 'Diagnosa Insomnia - Konsultasi Online')

@section('styles')
<style>
    .card-hover:hover {
        transform: translateY(-5px);
        transition: transform 0.3s ease;
    }
    .step-indicator.active {
        background-color: #4f46e5;
        color: white;
        transform: scale(1.1);
        box-shadow: 0 4px 6px -1px rgba(79, 70, 229, 0.2);
    }
    .fade-in {
        animation: fadeIn 0.5s ease-in-out;
    }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>
@endsection

@section('content')
<div class="min-h-screen bg-gradient-to-br from-gray-50 to-blue-50 py-8 px-4">
    <div class="max-w-4xl mx-auto">
        <!-- Header -->
        <div class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-2xl p-8 mb-8 shadow-lg">
            <div class="flex flex-col md:flex-row items-center justify-between">
                <div class="mb-6 md:mb-0">
                    <h1 class="text-3xl md:text-4xl font-bold mb-3">Diagnosa Insomnia</h1>
                    <p class="opacity-90 text-lg">Konsultasi online untuk mengevaluasi gangguan tidur Anda</p>
                </div>
                <div class="bg-white/20 backdrop-blur-sm rounded-xl px-5 py-3">
                    <div class="flex items-center">
                        <i class="fas fa-moon mr-3 text-xl"></i>
                        <div>
                            <p class="font-medium">Mode Konsultasi</p>
                            <p class="text-sm opacity-90">Step-by-step</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Progress Steps -->
        <div class="bg-white rounded-xl shadow-sm p-6 mb-8">
            <div class="flex justify-between items-center">
                @for($i = 1; $i <= 4; $i++)
                    <div class="flex flex-col items-center z-10">
                        <div class="w-12 h-12 rounded-full flex items-center justify-center mb-3 
                            {{ $i == $step ? 'bg-indigo-600 text-white step-indicator active' : 
                               ($i < $step ? 'bg-green-500 text-white' : 'bg-gray-200 text-gray-500') }}
                            transition-all duration-300">
                            @if($i < $step)
                                <i class="fas fa-check text-lg"></i>
                            @else
                                <span class="text-lg font-bold">{{ $i }}</span>
                            @endif
                        </div>
                        <span class="text-sm font-medium text-center">
                            @if($i == 1) Skrining Awal
                            @elseif($i == 2) Identifikasi
                            @elseif($i == 3) Gejala
                            @else Hasil
                            @endif
                        </span>
                    </div>
                    @if($i < 4)
                        <div class="flex-1 h-2 mx-2 {{ $i < $step ? 'bg-green-500' : 'bg-gray-200' }} transition-all duration-300"></div>
                    @endif
                @endfor
            </div>
        </div>

        <!-- Form Container -->
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden mb-8" id="step-container">
            <!-- Step content akan dimuat di sini via AJAX -->
            @include('diagnosa.partials.step1', ['pertanyaan' => $pertanyaan[0]])
        </div>

        <!-- Informasi Tambahan -->
        <div class="bg-white rounded-2xl shadow-sm p-6">
            <div class="flex flex-col md:flex-row items-start">
                <div class="bg-indigo-100 p-4 rounded-xl mb-4 md:mb-0 md:mr-6">
                    <i class="fas fa-info-circle text-indigo-600 text-2xl"></i>
                </div>
                <div class="flex-1">
                    <h3 class="font-semibold text-xl text-gray-800 mb-3">Informasi Penting</h3>
                    <p class="text-gray-600 mb-4">
                        Sistem diagnosa ini menggunakan pendekatan step-by-step untuk mengevaluasi gejala insomnia. 
                        Hasil yang diberikan berdasarkan kriteria klinis umum dan bersifat informatif.
                    </p>
                    <div class="flex flex-wrap gap-3">
                        <span class="bg-gray-100 px-4 py-2 rounded-lg text-sm border border-gray-200">
                            <i class="fas fa-shield-alt text-indigo-500 mr-2"></i> Data Aman & Privasi
                        </span>
                        <span class="bg-gray-100 px-4 py-2 rounded-lg text-sm border border-gray-200">
                            <i class="fas fa-clock text-indigo-500 mr-2"></i> Waktu: 2-3 menit
                        </span>
                        <span class="bg-gray-100 px-4 py-2 rounded-lg text-sm border border-gray-200">
                            <i class="fas fa-stethoscope text-indigo-500 mr-2"></i> Untuk Edukasi Kesehatan
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Data yang dikumpulkan
    let diagnosaData = {
        step1: null,
        step2: null,
        gejala: []
    };

    // CSRF Token untuk AJAX
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    // Fungsi utama untuk memproses step
    async function prosesStep(step, data) {
        try {
            // Update data lokal
            Object.assign(diagnosaData, data);
            
            // Tentukan endpoint berdasarkan step
            let endpoint = '';
            if (step === 1) endpoint = '/diagnosa-insomnia/proses-step1';
            else if (step === 2) endpoint = '/diagnosa-insomnia/proses-step2';
            else if (step === 3) endpoint = '/diagnosa-insomnia/proses-step3';
            
            // Kirim request ke server
            const response = await fetch(endpoint, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                body: JSON.stringify(diagnosaData)
            });

            const result = await response.json();
            
            if (result.success) {
                // Update tampilan
                document.getElementById('step-container').innerHTML = result.html;
                document.getElementById('step-container').classList.add('fade-in');
                
                // Update progress steps
                updateProgressSteps(result.next_step);
                
                // Scroll ke atas dengan animasi smooth
                window.scrollTo({ top: 0, behavior: 'smooth' });
            } else {
                alert('Terjadi kesalahan. Silakan coba lagi.');
            }
            
        } catch (error) {
            console.error('Error:', error);
            alert('Terjadi kesalahan pada koneksi. Silakan coba lagi.');
        }
    }

    // Fungsi untuk update progress steps
    function updateProgressSteps(currentStep) {
        const indicators = document.querySelectorAll('.step-indicator');
        const lines = document.querySelectorAll('.flex-1.h-2');
        
        indicators.forEach((indicator, index) => {
            const stepNumber = index + 1;
            indicator.classList.remove('active', 'bg-green-500', 'bg-gray-200', 'bg-indigo-600');
            
            if (stepNumber === currentStep) {
                indicator.classList.add('active', 'bg-indigo-600');
            } else if (stepNumber < currentStep) {
                indicator.classList.add('bg-green-500', 'text-white');
                indicator.innerHTML = '<i class="fas fa-check text-lg"></i>';
            } else {
                indicator.classList.add('bg-gray-200', 'text-gray-500');
                indicator.innerHTML = `<span class="text-lg font-bold">${stepNumber}</span>`;
            }
        });
        
        lines.forEach((line, index) => {
            line.classList.remove('bg-green-500', 'bg-gray-200');
            if (index + 1 < currentStep) {
                line.classList.add('bg-green-500');
            } else {
                line.classList.add('bg-gray-200');
            }
        });
    }

    // Fungsi untuk reset form ke awal
    async function resetDiagnosa() {
        try {
            const response = await fetch('/diagnosa-insomnia/reset', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                }
            });

            const result = await response.json();
            
            if (result.success) {
                // Reset data
                diagnosaData = { step1: null, step2: null, gejala: [] };
                
                // Update tampilan
                document.getElementById('step-container').innerHTML = result.html;
                updateProgressSteps(result.next_step);
                
                // Scroll ke atas
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }
            
        } catch (error) {
            console.error('Error:', error);
        }
    }
</script>
@endsection