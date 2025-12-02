<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DiagnosaController;
use App\Http\Controllers\GejalaController;
use App\Http\Controllers\PenyakitController;
use App\Http\Controllers\RuleController;
use App\Models\Gejala; // Tambahkan ini
use Illuminate\Http\Request; // Tambahkan ini

// Halaman utama
Route::get('/', function () {
    return view('welcome');
});

// Dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Group middleware auth
Route::middleware('auth')->group(function () {

    // ============================
    // PROFILE
    // ============================
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // ============================
    // MULTI-STEP DIAGNOSA (UTAMA)
    // ============================
    Route::prefix('diagnosa')->name('diagnosa.')->group(function () {
        // Index - Tampilkan diagnosa multi-step
        Route::get('/', [DiagnosaController::class, 'index'])->name('index');
        
        // Step routes
        Route::get('/step/{step}', [DiagnosaController::class, 'showStep'])->name('step');
        Route::post('/proses-step', [DiagnosaController::class, 'prosesStep'])->name('proses-step');
        
        // Proses step individu (untuk AJAX)
        Route::post('/proses-step1', [DiagnosaController::class, 'prosesStep1'])->name('proses-step1');
        Route::post('/proses-step2', [DiagnosaController::class, 'prosesStep2'])->name('proses-step2');
        Route::post('/proses-step3', [DiagnosaController::class, 'prosesStep3'])->name('proses-step3');
        
        // Hasil
        Route::get('/hasil', [DiagnosaController::class, 'hasil'])->name('hasil');
        
        // Detail riwayat
        Route::get('/riwayat/{id}', [DiagnosaController::class, 'detailRiwayat'])->name('detail');
        
        // Riwayat list
        Route::get('/riwayat', [DiagnosaController::class, 'riwayat'])->name('riwayat');
        
        // Hapus riwayat
        Route::delete('/riwayat/{id}', [DiagnosaController::class, 'hapusRiwayat'])->name('hapus-riwayat');
        Route::delete('/riwayat-semua', [DiagnosaController::class, 'hapusSemuaRiwayat'])->name('hapus-semua-riwayat');
        
        // Export riwayat
        Route::get('/export-riwayat', [DiagnosaController::class, 'exportRiwayat'])->name('export-riwayat');
        
        // Checklist (traditional)
        Route::get('/checklist', [DiagnosaController::class, 'checklist'])->name('checklist');
        Route::post('/proses-checklist', [DiagnosaController::class, 'proses'])->name('proses-checklist');
        
        // Reset
        Route::post('/reset', [DiagnosaController::class, 'resetDiagnosa'])->name('reset');
        
        // Untuk testing/debug (opsional)
        Route::get('/debug', function() {
            return view('diagnosa.debug');
        })->name('debug');
    });

    // ============================
    // CRUD GEJALA
    // ============================
    Route::resource('gejala', GejalaController::class);

    // ============================
    // CRUD PENYAKIT
    // ============================
    Route::resource('penyakit', PenyakitController::class);

    // ============================
    // CRUD RULES (Basis Aturan)
    // ============================
    Route::resource('rules', RuleController::class);
    
    // ============================
    // DASHBOARD ADMIN
    // ============================
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'admin'])->name('dashboard');
        Route::get('/statistik', [DashboardController::class, 'statistik'])->name('statistik');
    });
    
    // ============================
    // API ROUTES (untuk AJAX) - HARUS di dalam middleware auth
    // ============================
    Route::prefix('api')->name('api.')->group(function () {
        // API untuk detail gejala
        Route::get('/gejala-detail', function(Request $request) {
            $ids = explode(',', $request->query('ids', ''));
            if (empty($ids[0])) {
                return response()->json([]);
            }
            $gejala = Gejala::whereIn('id_gejala', $ids)->get(['id_gejala', 'kode_gejala', 'nama_gejala', 'deskripsi_gejala']);
            return response()->json($gejala);
        })->name('gejala.detail');
        
        // API untuk gejala
        Route::get('/gejala', [GejalaController::class, 'getGejala'])->name('gejala');
        
        // API untuk gejala berdasarkan penyakit
        Route::get('/penyakit/{id}/gejala', [PenyakitController::class, 'getGejalaByPenyakit'])->name('penyakit.gejala');
    });
});

// ============================
// PUBLIC ROUTE (tanpa login)
// ============================
Route::prefix('public')->name('public.')->group(function () {
    // Halaman diagnosa tanpa login
    Route::get('/diagnosa', function () {
        if (auth()->check()) {
            return redirect()->route('diagnosa.index');
        }
        return view('diagnosa.public-index');
    })->name('diagnosa');
    
    // Proses diagnosa publik (tanpa save ke database)
    Route::post('/diagnosa/proses', [DiagnosaController::class, 'prosesPublic'])->name('diagnosa.proses');
    
    // Hasil diagnosa publik
    Route::get('/diagnosa/hasil', [DiagnosaController::class, 'hasilPublic'])->name('diagnosa.hasil');
});

// ============================
// FALLBACK ROUTE
// ============================
Route::fallback(function () {
    return response()->view('errors.404', [], 404);
});

// Auth (login & register)
require __DIR__.'/auth.php';