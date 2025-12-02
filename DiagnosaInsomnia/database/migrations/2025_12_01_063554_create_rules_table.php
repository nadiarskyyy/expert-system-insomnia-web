<?php
// database/migrations/2024_01_03_create_rules_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('rules', function (Blueprint $table) {
            $table->id('id_rule');
            $table->foreignId('id_penyakit')->constrained('penyakit', 'id_penyakit');
            $table->foreignId('id_gejala')->constrained('gejala', 'id_gejala');
            $table->decimal('bobot', 3, 2)->default(1.00);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('rules');
    }
};