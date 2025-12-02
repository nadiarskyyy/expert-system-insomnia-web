<?php
// database/migrations/2024_01_02_create_penyakit_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('penyakit', function (Blueprint $table) {
            $table->id('id_penyakit');
            $table->string('nama_penyakit');
            $table->text('deskripsi');
            $table->text('solusi');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('penyakit');
    }
};