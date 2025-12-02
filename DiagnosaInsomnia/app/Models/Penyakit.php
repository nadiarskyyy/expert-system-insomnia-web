<?php
// app/Models/Penyakit.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penyakit extends Model
{
    use HasFactory;

    protected $table = 'penyakit';
    protected $primaryKey = 'id_penyakit';
    protected $fillable = ['nama_penyakit', 'deskripsi', 'solusi'];

    /**
     * Relasi many-to-many dengan Gejala melalui Rules
     */
    public function gejala()
    {
        return $this->belongsToMany(Gejala::class, 'rules', 'id_penyakit', 'id_gejala')
                    ->withPivot('bobot')
                    ->withTimestamps();
    }

    /**
     * Relasi one-to-many dengan Rules
     */
    public function rules()
    {
        return $this->hasMany(Rule::class, 'id_penyakit');
    }

    /**
     * Relasi one-to-many dengan Konsultasi
     */
    public function konsultasi()
    {
        return $this->hasMany(Konsultasi::class, 'id_penyakit');
    }
}