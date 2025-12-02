<?php

namespace App\Http\Controllers;

use App\Models\Gejala;
use App\Models\Penyakit;
use App\Models\Rule;
use App\Models\Konsultasi;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Log;

class DiagnosaController extends Controller
{
    // Data pertanyaan untuk multi-step diagnosa
    private $pertanyaanMultiStep = [
        [
            'id' => 1,
            'pertanyaan' => 'Apakah Anda mengalami kesulitan tidur dalam seminggu terakhir?',
            'tipe' => 'ya_tidak',
            'keterangan' => 'Pertanyaan awal untuk skrining insomnia'
        ],
        [
            'id' => 2,
            'pertanyaan' => 'Masalah tidur apa yang paling sering Anda alami?',
            'tipe' => 'pilihan',
            'opsi' => [
                'sulit_mulai' => 'Sulit memulai tidur',
                'sering_terbangun' => 'Sering terbangun di malam hari',
                'bangun_awal' => 'Bangun terlalu pagi',
                'kualitas_buruk' => 'Tidur tidak nyenyak',
                'kelelahan' => 'Mudah lelah di siang hari',
                'tidak_yakin' => 'Tidak yakin / semua terasa'
            ],
            'keterangan' => 'Ini membantu memilih kategori gejala'
        ]
    ];

    // Data hasil diagnosa multi-step
    private $hasilMultiStep = [
        'akut' => [
            'level' => 'Insomnia Akut',
            'deskripsi' => 'Anda mengalami gejala insomnia jangka pendek yang biasanya berlangsung beberapa hari hingga minggu.',
            'rekomendasi' => '1. Kelola stres dengan teknik relaksasi<br>2. Pertahankan rutinitas tidur yang konsisten',
            'warna' => 'bg-blue-100 border-blue-300 text-blue-800',
            'penyakit_id' => 1 // ID penyakit Insomnia Akut
        ],
        'kronis' => [
            'level' => 'Insomnia Kronis',
            'deskripsi' => 'Anda mengalami gangguan tidur yang berlangsung minimal 3 malam per minggu selama setidaknya 3 bulan.',
            'rekomendasi' => '1. Konsultasi dengan dokter spesialis<br>2. Terapi perilaku kognitif untuk insomnia',
            'warna' => 'bg-orange-100 border-orange-300 text-orange-800',
            'penyakit_id' => 2 // ID penyakit Insomnia Kronis
        ],
        'onset' => [
            'level' => 'Insomnia Onset',
            'deskripsi' => 'Anda mengalami kesulitan untuk memulai tidur di awal malam.',
            'rekomendasi' => '1. Teknik relaksasi progresif<br>2. Batasi waktu di tempat tidur jika tidak bisa tidur',
            'warna' => 'bg-purple-100 border-purple-300 text-purple-800',
            'penyakit_id' => 3 // ID penyakit Insomnia Onset
        ],
        'maintenance' => [
            'level' => 'Insomnia Maintenance',
            'deskripsi' => 'Anda mengalami kesulitan mempertahankan tidur dan sering terbangun di malam hari.',
            'rekomendasi' => '1. Bangun dari tempat tidur jika tidak bisa tidur setelah 20 menit<br>2. Hindari kafein di sore hari',
            'warna' => 'bg-teal-100 border-teal-300 text-teal-800',
            'penyakit_id' => 4 // ID penyakit Insomnia Maintenance
        ],
        'mixed' => [
            'level' => 'Insomnia Mixed',
            'deskripsi' => 'Anda mengalami kombinasi dari kesulitan memulai tidur dan mempertahankan tidur.',
            'rekomendasi' => '1. Kombinasi terapi untuk insomnia onset dan maintenance<br>2. Evaluasi pola tidur menyeluruh',
            'warna' => 'bg-indigo-100 border-indigo-300 text-indigo-800',
            'penyakit_id' => 5 // ID penyakit Insomnia Mixed
        ],
        'tidak' => [
            'level' => 'Tidak Terdeteksi Insomnia',
            'deskripsi' => 'Berdasarkan gejala yang Anda pilih, tidak terdeteksi gangguan insomnia yang signifikan.',
            'rekomendasi' => 'Pertahankan kebiasaan tidur sehat dan rutinitas yang baik.',
            'warna' => 'bg-green-100 border-green-300 text-green-800',
            'penyakit_id' => null
        ]
    ];

    /**
     * ============================================
     * MULTI-STEP DIAGNOSA
     * ============================================
     */

    /**
     * Tampilkan halaman multi-step diagnosa
     */
    public function index(): View
    {
        // Reset session diagnosa saat mulai baru
        Session::forget('diagnosa');
        
        return view('diagnosa.Index', [
            'pertanyaan' => $this->pertanyaanMultiStep,
            'step' => 1,
            'totalSteps' => 4
        ]);
    }

    /**
     * Tampilkan step tertentu (untuk route: /step/{step})
     */
    public function showStep($step): View
    {
        $diagnosa = Session::get('diagnosa', []);
        
        if ($step == 1) {
            return view('diagnosa.partials.step1', [
                'pertanyaan' => [
                    'pertanyaan' => 'Apakah Anda mengalami kesulitan tidur dalam seminggu terakhir?',
                    'keterangan' => 'Pertanyaan awal untuk skrining insomnia'
                ]
            ]);
        } elseif ($step == 2) {
            $gejalas = Gejala::all();
            
            return view('diagnosa.partials.step2', [
                'pertanyaan' => [
                    'pertanyaan' => 'Masalah tidur apa yang paling dominan Anda alami?',
                    'keterangan' => 'Pilih satu yang paling sering terjadi',
                    'opsi' => [
                        'sulit_mulai' => 'Sulit Memulai Tidur',
                        'sering_terbangun' => 'Sering Terbangun',
                        'bangun_awal' => 'Bangun Terlalu Awal',
                        'kualitas_buruk' => 'Kualitas Tidur Buruk',
                        'kelelahan' => 'Kelelahan Siang Hari'
                    ]
                ],
                'gejalas' => $gejalas
            ]);
        } elseif ($step == 3) {
            $kategori = $diagnosa['kategori'] ?? 'sulit_mulai';
            $gejala = Gejala::all();
            
            return view('diagnosa.partials.step3', [
                'gejala' => $gejala,
                'kategori' => $kategori
            ]);
        }
        
        abort(404, 'Step tidak ditemukan');
    }

    /**
     * Proses semua step secara umum (untuk route: /proses-step)
     */
    public function prosesStep(Request $request)
    {
        $step = $request->input('step');
        $data = $request->input('data');
        
        Log::info('Proses Step Umum:', ['step' => $step, 'data' => $data]);
        
        $diagnosa = Session::get('diagnosa', []);
        
        if ($step == 1) {
            $diagnosa['jawaban'] = $data['jawaban'];
            
            if ($data['jawaban'] == 'tidak') {
                Session::put('diagnosa', $diagnosa);
                
                $konsultasiId = null;
                if (Auth::check()) {
                    $konsultasi = Konsultasi::create([
                        'user_id' => Auth::id(),
                        'id_penyakit' => null,
                        'confidence' => 0,
                        'gejala_terpilih' => json_encode([]),
                        'metode' => 'multi-step',
                        'kategori_keluhan' => 'tidak_insomnia'
                    ]);
                    $konsultasiId = $konsultasi->id_konsultasi;
                }
                
                return response()->json([
                    'success' => true,
                    'redirect' => route('diagnosa.hasil', $konsultasiId ? ['id' => $konsultasiId] : [])
                ]);
            }
            
            Session::put('diagnosa', $diagnosa);
            
            return response()->json([
                'success' => true,
                'redirect' => route('diagnosa.step', ['step' => 2])
            ]);
            
        } elseif ($step == 2) {
            $diagnosa['kategori'] = $data['kategori'];
            Session::put('diagnosa', $diagnosa);
            
            return response()->json([
                'success' => true,
                'redirect' => route('diagnosa.step', ['step' => 3])
            ]);
            
        } elseif ($step == 3) {
            $diagnosa['gejala'] = $data['gejala'];
            
            // HITUNG HASIL DENGAN LOGIKA BARU
            $jumlahGejala = count($data['gejala']);
            $kategori = $diagnosa['kategori'] ?? '';
            
            // LOGIKA DIAGNOSA BERDASARKAN DATABASE
            if ($jumlahGejala == 0) {
                $hasilKey = 'tidak';
            } elseif ($jumlahGejala == 1) {
                $hasilKey = 'akut';
            } elseif ($jumlahGejala == 2) {
                if (in_array($kategori, ['sulit_mulai', 'bangun_awal'])) {
                    $hasilKey = 'onset';
                } else {
                    $hasilKey = 'maintenance';
                }
            } elseif ($jumlahGejala == 3) {
                $hasilKey = 'mixed';
            } else {
                $hasilKey = 'kronis';
            }
            
            $diagnosa['hasil'] = $this->hasilMultiStep[$hasilKey];
            Session::put('diagnosa', $diagnosa);
            
            // Simpan ke database
            $konsultasiId = null;
            if (Auth::check()) {
                $confidence = min($jumlahGejala * 20, 100); // Batasi maksimal 100%
                
                $konsultasi = Konsultasi::create([
                    'user_id' => Auth::id(),
                    'id_penyakit' => $this->hasilMultiStep[$hasilKey]['penyakit_id'],
                    'confidence' => $confidence,
                    'gejala_terpilih' => json_encode($data['gejala']),
                    'metode' => 'multi-step',
                    'kategori_keluhan' => $kategori
                ]);
                $konsultasiId = $konsultasi->id_konsultasi;
            }
            
            return response()->json([
                'success' => true,
                'redirect' => route('diagnosa.hasil', $konsultasiId ? ['id' => $konsultasiId] : [])
            ]);
        }
        
        return response()->json([
            'success' => false,
            'message' => 'Step tidak valid'
        ]);
    }

    /**
     * Tampilkan hasil diagnosa
     */
    public function hasil(Request $request): View
    {
        $diagnosa = Session::get('diagnosa', []);
        $id = $request->query('id');
        
        $konsultasi = null;
        if ($id && Auth::check()) {
            $konsultasi = Konsultasi::find($id);
            
            if ($konsultasi) {
                // Pastikan gejala_terpilih adalah array
                $gejalaIds = $konsultasi->gejala_terpilih;
                if (is_string($gejalaIds)) {
                    $gejalaIds = json_decode($gejalaIds, true) ?? [];
                }
                
                $gejalaDipilih = !empty($gejalaIds) 
                    ? Gejala::whereIn('id_gejala', $gejalaIds)->get() 
                    : collect([]);
                
                $jumlahGejala = count($gejalaIds);
                $kategori = $konsultasi->kategori_keluhan ?? '';
                
                if ($jumlahGejala == 0) {
                    $hasilKey = 'tidak';
                } elseif ($jumlahGejala == 1) {
                    $hasilKey = 'akut';
                } elseif ($jumlahGejala == 2) {
                    if (in_array($kategori, ['sulit_mulai', 'bangun_awal'])) {
                        $hasilKey = 'onset';
                    } else {
                        $hasilKey = 'maintenance';
                    }
                } elseif ($jumlahGejala == 3) {
                    $hasilKey = 'mixed';
                } else {
                    $hasilKey = 'kronis';
                }
                
                $diagnosa['hasil'] = $this->hasilMultiStep[$hasilKey];
                $diagnosa['gejalaDipilih'] = $gejalaDipilih;
                $diagnosa['jumlahGejala'] = $jumlahGejala;
                $diagnosa['confidence'] = $konsultasi->confidence;
            }
        }
        
        return view('diagnosa.partials.hasil', compact('diagnosa', 'konsultasi'));
    }

    /**
     * Proses step 1 - Pertanyaan awal (Ya/Tidak)
     */
    public function prosesStep1(Request $request)
    {
        Log::info('Step 1 Request:', $request->all());
        
        $validated = $request->validate([
            'jawaban' => 'required|in:ya,tidak'
        ]);

        $jawaban = $validated['jawaban'];
        
        if ($jawaban === 'tidak') {
            return response()->json([
                'success' => true,
                'next_step' => 4,
                'data' => [
                    'step1' => $jawaban,
                    'hasil' => $this->hasilMultiStep['tidak']
                ],
                'html' => view('diagnosa.partials.hasil', [
                    'hasil' => $this->hasilMultiStep['tidak']
                ])->render()
            ]);
        }
        
        return response()->json([
            'success' => true,
            'next_step' => 2,
            'data' => ['step1' => $jawaban],
            'html' => view('diagnosa.partials.step2', [
                'pertanyaan' => $this->pertanyaanMultiStep[1]
            ])->render()
        ]);
    }

    /**
     * Proses step 2 - Pilih kategori masalah
     */
    public function prosesStep2(Request $request)
    {
        Log::info('Step 2 Request:', $request->all());
        
        $validated = $request->validate([
            'kategori' => 'required|in:sulit_mulai,sering_terbangun,bangun_awal,kualitas_buruk,kelelahan,tidak_yakin',
            'step1' => 'required|in:ya'
        ]);

        $kategori = $validated['kategori'];
        $step1 = $validated['step1'];
        
        $allGejala = Gejala::orderBy('kode_gejala')->get();
        
        $kategoriMapping = [
            'sulit_mulai' => ['G01'],
            'sering_terbangun' => ['G02'],
            'bangun_awal' => ['G03'],
            'kualitas_buruk' => ['G04'],
            'kelelahan' => ['G05'],
            'tidak_yakin' => ['G01', 'G02', 'G03', 'G04', 'G05']
        ];
        
        $gejalaFiltered = $allGejala->filter(function ($gejala) use ($kategoriMapping, $kategori) {
            return in_array($gejala->kode_gejala, $kategoriMapping[$kategori] ?? []);
        });
        
        return response()->json([
            'success' => true,
            'next_step' => 3,
            'data' => [
                'step1' => $step1,
                'step2' => $kategori
            ],
            'html' => view('diagnosa.partials.step3', [
                'gejala' => $gejalaFiltered,
                'kategori' => $kategori
            ])->render()
        ]);
    }

    /**
     * Proses step 3 - Pilih gejala spesifik dan hitung hasil
     */
    public function prosesStep3(Request $request)
    {
        Log::info('Step 3 Request:', $request->all());
        
        $validated = $request->validate([
            'gejala' => 'required|array|min:1',
            'gejala.*' => 'exists:gejala,id_gejala',
            'step1' => 'required',
            'step2' => 'required'
        ]);

        $selectedGejala = $validated['gejala'];
        $step1 = $validated['step1'];
        $step2 = $validated['step2'];
        
        // LOGIKA DIAGNOSA BARU
        $jumlahGejala = count($selectedGejala);
        
        if ($jumlahGejala == 0) {
            $hasilKey = 'tidak';
        } elseif ($jumlahGejala == 1) {
            $hasilKey = 'akut';
        } elseif ($jumlahGejala == 2) {
            if (in_array($step2, ['sulit_mulai', 'bangun_awal'])) {
                $hasilKey = 'onset';
            } else {
                $hasilKey = 'maintenance';
            }
        } elseif ($jumlahGejala == 3) {
            $hasilKey = 'mixed';
        } else {
            $hasilKey = 'kronis';
        }
        
        $hasil = $this->hasilMultiStep[$hasilKey];
        $gejalaDipilih = Gejala::whereIn('id_gejala', $selectedGejala)->get();
        
        if (Auth::check()) {
            $confidence = min($jumlahGejala * 20, 100);
            
            Konsultasi::create([
                'user_id' => Auth::id(),
                'id_penyakit' => $hasil['penyakit_id'],
                'confidence' => $confidence,
                'gejala_terpilih' => json_encode($selectedGejala),
                'metode' => 'multi-step',
                'kategori_keluhan' => $step2
            ]);
        }
        
        return response()->json([
            'success' => true,
            'next_step' => 4,
            'data' => [
                'step1' => $step1,
                'step2' => $step2,
                'gejala' => $selectedGejala,
                'hasil' => $hasil
            ],
            'html' => view('diagnosa.partials.hasil', [
                'hasil' => $hasil,
                'gejalaDipilih' => $gejalaDipilih,
                'jumlahGejala' => $jumlahGejala
            ])->render()
        ]);
    }

    /**
     * Reset diagnosa ke awal
     */
    public function resetDiagnosa()
    {
        Session::forget('diagnosa');
        
        return response()->json([
            'success' => true,
            'next_step' => 1,
            'html' => view('diagnosa.partials.step1', [
                'pertanyaan' => $this->pertanyaanMultiStep[0]
            ])->render()
        ]);
    }

    /**
     * ============================================
     * TRADITIONAL CHECKLIST DIAGNOSA (FORWARD CHAINING)
     * ============================================
     */

    /**
     * Tampilkan halaman checklist tradisional
     */
    public function checklist(): View
    {
        $gejala = Gejala::orderBy('kode_gejala')->get();
        return view('diagnosa.checklist', compact('gejala'));
    }

    /**
     * Proses diagnosa dengan forward chaining
     */
    public function proses(Request $request): View
    {
        $validated = $request->validate([
            'gejala' => 'required|array|min:1',
            'gejala.*' => 'exists:gejala,id_gejala',
        ]);

        $selectedGejala = $validated['gejala'];
        
        if (empty($selectedGejala)) {
            return view('diagnosa.Hasil', [
                'hasilDiagnosa' => [
                    'penyakit' => null,
                    'confidence' => 0,
                    'matched_gejala' => [],
                    'message' => 'Tidak ada gejala yang dipilih. Silakan pilih minimal 1 gejala.'
                ],
                'comorbidityAnalysis' => ['comorbidities' => [], 'warnings' => []]
            ]);
        }
        
        $hasilDiagnosa = $this->forwardChaining($selectedGejala);
        $comorbidityAnalysis = $this->analyzeComorbidities($selectedGejala);

        if (Auth::check()) {
            Konsultasi::create([
                'user_id' => Auth::id(),
                'id_penyakit' => $hasilDiagnosa['penyakit'] ? $hasilDiagnosa['penyakit']->id_penyakit : null,
                'confidence' => $hasilDiagnosa['confidence'],
                'gejala_terpilih' => json_encode($selectedGejala),
                'metode' => 'checklist'
            ]);
        }

        return view('diagnosa.Hasil', compact('hasilDiagnosa', 'comorbidityAnalysis'));
    }

    /**
     * Forward Chaining Algorithm
     */
    private function forwardChaining(array $selectedGejala): array
    {
        // JIKA TIDAK ADA GEJALA
        if (empty($selectedGejala)) {
            return [
                'penyakit' => null, 
                'confidence' => 0,
                'matched_gejala' => [],
                'total_matched' => 0,
                'total_rules' => 0,
                'message' => 'Tidak ada gejala yang dipilih'
            ];
        }
        
        $penyakitList = Penyakit::with(['rules', 'gejala'])->get();
        $results = [];
        
        foreach ($penyakitList as $penyakit) {
            $totalEvidenceWeight = 0;
            $matchedEvidenceWeight = 0;
            $matchedGejala = [];
            
            foreach ($penyakit->rules as $rule) {
                $totalEvidenceWeight += $rule->bobot;
                
                if (in_array($rule->id_gejala, $selectedGejala)) {
                    $matchedEvidenceWeight += $rule->bobot;
                    $matchedGejala[] = $rule->gejala;
                }
            }
            
            if ($totalEvidenceWeight > 0) {
                $confidence = ($matchedEvidenceWeight / $totalEvidenceWeight) * 100;
                
                if ($confidence >= 50) {
                    $results[] = [
                        'penyakit' => $penyakit,
                        'confidence' => round($confidence, 2),
                        'matched_gejala' => $matchedGejala,
                        'total_matched' => $matchedEvidenceWeight,
                        'total_rules' => $totalEvidenceWeight
                    ];
                }
            }
        }
        
        usort($results, function($a, $b) {
            return $b['confidence'] <=> $a['confidence'];
        });
        
        return !empty($results) ? $results[0] : [
            'penyakit' => null, 
            'confidence' => 0,
            'matched_gejala' => [],
            'total_matched' => 0,
            'total_rules' => 0,
            'message' => 'Tidak ada penyakit yang cocok dengan gejala yang dipilih'
        ];
    }

    /**
     * Analisis komorbiditas
     */
    private function analyzeComorbidities(array $selectedGejala): array
    {
        $comorbidities = [];
        $warnings = [];
        $symptomsCount = count($selectedGejala);
        
        if ($symptomsCount >= 5) {
            $warnings[] = "Multiple gejala insomnia teridentifikasi - disarankan evaluasi komprehensif";
        }
        
        if ($symptomsCount < 2) {
            $warnings[] = "Gejala yang dipilih sangat sedikit - hasil diagnosa mungkin kurang akurat";
        }
        
        return [
            'comorbidities' => $comorbidities,
            'warnings' => $warnings
        ];
    }

   /**
 * Tampilkan riwayat diagnosa
 */
public function riwayat(): View
{
    $riwayat = Konsultasi::with('penyakit')
        ->where('user_id', Auth::id())
        ->orderBy('created_at', 'desc')
        ->get()
        ->map(function ($item) {
            // Pastikan gejala_terpilih adalah array
            $gejalaIds = $item->gejala_terpilih;
            
            if (is_string($gejalaIds) && !empty($gejalaIds)) {
                // Decode JSON string
                $decoded = json_decode($gejalaIds, true);
                $item->gejala_terpilih = is_array($decoded) ? $decoded : [];
            } elseif (empty($gejalaIds)) {
                $item->gejala_terpilih = [];
            }
            
            // Hitung jumlah gejala
            $item->jumlah_gejala = is_array($item->gejala_terpilih) 
                ? count($item->gejala_terpilih) 
                : 0;
                
            return $item;
        });
        
    return view('diagnosa.Riwayat', compact('riwayat'));
}
    
    /**
     * Hapus riwayat berdasarkan ID
     */
    public function hapusRiwayat($id)
    {
        $riwayat = Konsultasi::where('id_konsultasi', $id)
                       ->where('user_id', Auth::id())
                       ->first();
        
        if ($riwayat) {
            $riwayat->delete();
            return response()->json(['success' => true, 'message' => 'Riwayat berhasil dihapus']);
        }
        
        return response()->json(['success' => false, 'message' => 'Riwayat tidak ditemukan'], 404);
    }

    /**
     * Hapus semua riwayat
     */
    public function hapusSemuaRiwayat()
    {
        $deleted = Konsultasi::where('user_id', Auth::id())->delete();
        
        if ($deleted) {
            return redirect()->route('diagnosa.riwayat')
                         ->with('success', 'Semua riwayat berhasil dihapus.');
        }
        
        return redirect()->route('diagnosa.riwayat')
                     ->with('error', 'Gagal menghapus riwayat.');
    }
    
    /**
     * Tampilkan detail riwayat konsultasi
     */
    public function detailRiwayat($id): View
    {
        $riwayat = Konsultasi::with('penyakit')
            ->where('id_konsultasi', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();
            
        // Decode gejala_terpilih jika berupa string JSON
        $gejalaIds = $riwayat->gejala_terpilih;
        if (is_string($gejalaIds)) {
            $gejalaIds = json_decode($gejalaIds, true) ?? [];
        }
        
        $gejalaDipilih = !empty($gejalaIds) 
            ? Gejala::whereIn('id_gejala', $gejalaIds)->get() 
            : collect([]);
        
        return view('diagnosa.detail', compact('riwayat', 'gejalaDipilih'));
    }
    
    /**
     * Export riwayat diagnosa
     */
    public function exportRiwayat()
    {
        $riwayat = Konsultasi::with('penyakit')
            ->where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();
            
        // Format data untuk export
        $data = [];
        foreach ($riwayat as $item) {
            $data[] = [
                'Tanggal' => $item->created_at->format('d-m-Y H:i'),
                'Metode' => $item->metode,
                'Diagnosa' => $item->penyakit ? $item->penyakit->nama_penyakit : 'Tidak Terdeteksi',
                'Confidence' => $item->confidence . '%',
                'Gejala Terpilih' => $item->gejala_terpilih
            ];
        }
        
        // Untuk sementara hanya tampilkan array
        // Bisa dikembangkan untuk export ke PDF/Excel
        return response()->json($data);
    }
}