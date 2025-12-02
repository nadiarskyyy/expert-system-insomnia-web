<?php
// database/seeders/InsomniaSeeder.php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Gejala;
use App\Models\Penyakit;
use App\Models\Rule;

class InsomniaSeeder extends Seeder
{
    public function run()
    {
        // Seed Gejala
        $gejalaData = [
            ['G01', 'Sulit memulai tidur > 30 menit', 'Kesulitan untuk memulai tidur dalam waktu lebih dari 30 menit setelah berbaring'],
            ['G02', 'Sering terbangun di malam hari', 'Sering terbangun di tengah malam dan sulit untuk kembali tidur'],
            ['G03', 'Bangun terlalu pagi', 'Bangun lebih awal dari yang diinginkan dan tidak bisa tidur kembali'],
            ['G04', 'Tidur tidak nyenyak', 'Kualitas tidur buruk, tidak merasa segar setelah bangun'],
            ['G05', 'Kelelahan di siang hari', 'Mengalami kelelahan, kantuk, atau kurang energi di siang hari'],
            ['G06', 'Konsentrasi menurun', 'Sulit berkonsentrasi, mudah lupa, atau performa kerja menurun'],
            ['G07', 'Cemas sebelum tidur', 'Perasaan cemas, khawatir, atau stres ketika akan tidur'],
        ];

        foreach ($gejalaData as $data) {
            Gejala::create([
                'kode_gejala' => $data[0],
                'nama_gejala' => $data[1],
                'deskripsi_gejala' => $data[2],
            ]);
        }

        // Seed Penyakit
        $penyakitData = [
            [
                'Insomnia Akut',
                'Gangguan tidur jangka pendek yang biasanya berlangsung beberapa hari hingga minggu, sering disebabkan oleh stres atau perubahan lingkungan.',
                '1. Kelola stres dengan teknik relaksasi\n2. Pertahankan jadwal tidur teratur\n3. Hindari kafein dan alkohol sebelum tidur\n4. Ciptakan lingkungan tidur yang nyaman\n5. Lakukan aktivitas relaksasi sebelum tidur'
            ],
            [
                'Insomnia Kronis',
                'Gangguan tidur yang berlangsung minimal 3 malam per minggu selama setidaknya 3 bulan, dapat disebabkan oleh kondisi medis atau psikologis.',
                '1. Konsultasi dengan dokter spesialis\n2. Terapi perilaku kognitif untuk insomnia\n3. Penggunaan obat sesuai resep dokter\n4. Manajemen kondisi medis yang mendasari\n5. Terapi cahaya untuk mengatur ritme sirkadian'
            ],
            [
                'Insomnia Onset',
                'Kesulitan untuk memulai tidur di awal malam, sering dikaitkan dengan kecemasan atau kebiasaan tidur yang buruk.',
                '1. Teknik relaksasi progresif\n2. Batasi waktu di tempat tidur hanya untuk tidur\n3. Hindari screen time 1 jam sebelum tidur\n4. Mandi air hangat sebelum tidur\n5. Baca buku yang menenangkan'
            ],
            [
                'Insomnia Maintenance',
                'Kesulitan mempertahankan tidur, sering terbangun di malam hari dan sulit kembali tidur.',
                '1. Bangun dari tempat tidur jika tidak bisa tidur setelah 20 menit\n2. Hindari melihat jam terus menerus\n3. Kurangi konsumsi cairan sebelum tidur\n4. Atur suhu ruangan yang nyaman\n5. Gunakan white noise jika perlu'
            ],
            [
                'Insomnia Mixed',
                'Kombinasi dari kesulitan memulai tidur dan mempertahankan tidur, dengan gejala yang bervariasi.',
                '1. Kombinasi terapi untuk insomnia onset dan maintenance\n2. Cognitive Behavioral Therapy for Insomnia (CBT-I)\n3. Sleep restriction therapy\n4. Stimulus control therapy\n5. Konsistensi dalam jadwal tidur-bangun'
            ],
        ];

        foreach ($penyakitData as $data) {
            Penyakit::create([
                'nama_penyakit' => $data[0],
                'deskripsi' => $data[1],
                'solusi' => $data[2],
            ]);
        }

        // Seed Rules (Hubungan Penyakit-Gejala)
       // database/seeders/InsomniaSeeder.php - GANTI bagian rules

$rules = [
    // INSOMNIA AKUT (Stress-related - Riemann et al., 2010)
    [1, 1, 0.85],  // Sulit memulai tidur - moderate
    [1, 7, 0.90],  // Cemas sebelum tidur - high (stressor indicator)
    [1, 5, 0.75],  // Kelelahan siang hari - moderate
    
    // INSOMNIA KRONIS (Comprehensive - Morin & Benca, 2012)  
    [2, 1, 0.80],  // Sulit memulai tidur
    [2, 2, 0.95],  // Sering terbangun - very high (main feature)
    [2, 3, 0.85],  // Bangun terlalu pagi
    [2, 4, 0.90],  // Tidur tidak nyenyak - high
    [2, 5, 0.88],  // Kelelahan siang hari - high
    [2, 6, 0.82],  // Konsentrasi menurun
    [2, 7, 0.78],  // Cemas sebelum tidur
    
    // INSOMNIA ONSET (Sleep initiation - ICSD-3)
    [3, 1, 0.95],  // Sulit memulai tidur - very high (primary symptom)
    [3, 7, 0.88],  // Cemas sebelum tidur - high
    
    // INSOMNIA MAINTENANCE (Sleep maintenance - Buysse et al., 2013)
    [4, 2, 0.96],  // Sering terbangun - very high (primary symptom)
    [4, 3, 0.91],  // Bangun terlalu pagi - high  
    [4, 4, 0.89],  // Tidur tidak nyenyak - high
    
    // INSOMNIA MIXED (Combined - Clinical practice)
    [5, 1, 0.82],  // Sulit memulai tidur
    [5, 2, 0.84],  // Sering terbangun
    [5, 4, 0.79],  // Tidur tidak nyenyak
    [5, 5, 0.76],  // Kelelahan siang hari
    [5, 6, 0.73],  // Konsentrasi menurun
];
        foreach ($rules as $rule) {
            Rule::create([
                'id_penyakit' => $rule[0],
                'id_gejala' => $rule[1],
                'bobot' => $rule[2],
            ]);
        }
    }
}