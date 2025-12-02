<?php
// app/Models/Konsultasi.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Konsultasi extends Model
{
    use HasFactory;

    protected $table = 'konsultasi';
    protected $primaryKey = 'id_konsultasi';
    protected $fillable = ['user_id', 'id_penyakit', 'confidence', 'gejala_terpilih'];

    protected $casts = [
        'gejala_terpilih' => 'array',
    ];
     public function getJumlahGejalaAttribute()
    {
        $gejala = $this->gejala_terpilih ?? [];
        return is_array($gejala) ? count($gejala) : 0;
    }

    /**
     * Relasi belongsTo dengan User
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi belongsTo dengan Penyakit
     */
    public function penyakit()
    {
        return $this->belongsTo(Penyakit::class, 'id_penyakit');
    }
}