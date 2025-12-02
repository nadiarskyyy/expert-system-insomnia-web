<?php
// database/migrations/2024_01_04_create_konsultasi_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('konsultasi', function (Blueprint $table) {
            $table->id('id_konsultasi');
            $table->foreignId('user_id')->constrained();
            $table->foreignId('id_penyakit')->nullable()->constrained('penyakit', 'id_penyakit');
            $table->decimal('confidence', 5, 2)->nullable();
            $table->text('gejala_terpilih');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('konsultasi');
    }
};