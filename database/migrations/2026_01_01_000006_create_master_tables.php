<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('area_pikets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rayon_id')->constrained('rayons')->cascadeOnDelete();
            $table->string('nama');
            $table->text('deskripsi')->nullable();
            $table->timestamps();
        });

        Schema::create('kategori_pelanggarans', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->enum('jenis', ['ringan', 'sedang', 'berat', 'apresiasi']);
            $table->integer('poin_default'); // negatif untuk pelanggaran, positif untuk apresiasi
            $table->timestamps();
        });

        Schema::create('kategori_kas', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kategori_kas');
        Schema::dropIfExists('kategori_pelanggarans');
        Schema::dropIfExists('area_pikets');
    }
};
