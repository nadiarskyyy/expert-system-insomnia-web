<?php
// app/Http/Controllers/HomeController.php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Gejala;
use App\Models\Penyakit;
use App\Models\Rule;
use App\Models\Konsultasi;

class HomeController extends Controller
{
    public function index()
    {
        $stats = [
            'totalGejala' => Gejala::count(),
            'totalPenyakit' => Penyakit::count(), 
            'totalRules' => Rule::count(),
            'totalKonsultasi' => Konsultasi::count(),
        ];

        return view('dashboard', $stats);
    }
}