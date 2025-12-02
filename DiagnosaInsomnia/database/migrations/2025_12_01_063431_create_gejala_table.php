<?php
// database/migrations/2024_01_01_create_gejala_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('gejala', function (Blueprint $table) {
            $table->id('id_gejala');
            $table->string('kode_gejala', 10)->unique();
            $table->string('nama_gejala');
            $table->text('deskripsi_gejala');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('gejala');
    }
};