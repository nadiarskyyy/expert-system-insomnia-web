<?php

namespace App\Http\Controllers;

use App\Models\Gejala;
use App\Models\Penyakit;
use App\Models\Rule;
use App\Models\Konsultasi;

class DashboardController extends Controller
{
    public function index()
    {
        $totalGejala = Gejala::count();
        $totalPenyakit = Penyakit::count();
        $totalRules = Rule::count();
        $totalKonsultasi = Konsultasi::count(); // ← Tambahan

        return view('dashboard', compact(
            'totalGejala',
            'totalPenyakit',
            'totalRules',
            'totalKonsultasi'
        ));
    }
}
