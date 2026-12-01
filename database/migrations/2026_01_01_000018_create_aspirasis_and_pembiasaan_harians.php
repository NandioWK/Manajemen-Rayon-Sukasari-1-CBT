<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Kotak Aspirasi, Anti-Bullying, & Layanan Konseling Sebaya Rayon Sukasari 1
        Schema::create('aspirasis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rayon_id')->constrained('rayons')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('kategori', 50)->default('aspirasi_rayon'); // peer_counseling, anti_bullying, aspirasi_rayon, keluhan_fasilitas
            $table->string('judul', 200);
            $table->text('isi');
            $table->boolean('is_anonim')->default(false);
            $table->string('status', 30)->default('menunggu'); // menunggu, diproses, selesai
            $table->text('tanggapan')->nullable();
            $table->foreignId('ditanggapi_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->dateTime('ditanggapi_pada')->nullable();
            $table->timestamps();

            $table->index(['rayon_id', 'status']);
            $table->index('user_id');
            $table->index('kategori');
        });

        // 2. Jurnal Pembiasaan Karakter & Ibadah Harian Rayon Sukasari 1 (Amaliah Wikrama)
        Schema::create('pembiasaan_harians', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rayon_id')->constrained('rayons')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->date('tanggal');
            $table->json('sholat_fardhu')->nullable(); // array string: ['subuh', 'dzuhur', 'ashar', 'maghrib', 'isya']
            $table->boolean('sholat_dhuha')->default(false);
            $table->boolean('tadarus_literasi')->default(false);
            $table->boolean('olahraga_sehat')->default(false);
            $table->string('kebaikan_harian', 255)->nullable();
            $table->unsignedTinyInteger('skor_kepatuhan')->default(0); // 0-100%
            $table->string('catatan_guru', 255)->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'tanggal'], 'unique_user_tanggal_pembiasaan');
            $table->index(['rayon_id', 'tanggal']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembiasaan_harians');
        Schema::dropIfExists('aspirasis');
    }
};

