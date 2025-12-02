<?php
// app/Models/Rule.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rule extends Model
{
    use HasFactory;

    protected $table = 'rules';
    protected $primaryKey = 'id_rule';
    protected $fillable = ['id_penyakit', 'id_gejala', 'bobot'];

    /**
     * Relasi belongsTo dengan Penyakit
     */
    public function penyakit()
    {
        return $this->belongsTo(Penyakit::class, 'id_penyakit');
    }

    /**
     * Relasi belongsTo dengan Gejala
     */
    public function gejala()
    {
        return $this->belongsTo(Gejala::class, 'id_gejala');
    }
}