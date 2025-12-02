<?php
// app/Models/Gejala.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Gejala extends Model
{
    use HasFactory;

    protected $table = 'gejala';
    protected $primaryKey = 'id_gejala';
    protected $fillable = ['kode_gejala', 'nama_gejala', 'deskripsi_gejala'];

    /**
     * Relasi many-to-many dengan Penyakit melalui Rules
     */
    public function penyakit()
    {
        return $this->belongsToMany(Penyakit::class, 'rules', 'id_gejala', 'id_penyakit')
                    ->withPivot('bobot')
                    ->withTimestamps();
    }

    /**
     * Relasi one-to-many dengan Rules
     */
    public function rules()
    {
        return $this->hasMany(Rule::class, 'id_gejala');
    }
}