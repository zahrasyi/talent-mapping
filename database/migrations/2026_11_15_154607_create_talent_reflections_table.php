<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('talent_reflections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('talent_result_id')->nullable()->constrained('talent_results')->cascadeOnDelete();

            // Jawaban skala 1 - 5 untuk 10 pernyataan refleksi
            $table->unsignedTinyInteger('r1');
            $table->unsignedTinyInteger('r2');
            $table->unsignedTinyInteger('r3');
            $table->unsignedTinyInteger('r4');
            $table->unsignedTinyInteger('r5');
            $table->unsignedTinyInteger('r6');
            $table->unsignedTinyInteger('r7');
            $table->unsignedTinyInteger('r8');
            $table->unsignedTinyInteger('r9');
            $table->unsignedTinyInteger('r10');

            // Total skor (maksimal 50) & kolom opsional catatan komitmen diri
            $table->unsignedTinyInteger('total_skor')->nullable();
            $table->text('catatan_komitmen')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('talent_reflections');
    }
};