<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kegiatans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rayon_id')->constrained('rayons')->cascadeOnDelete();
            $table->string('judul');
            $table->string('slug')->unique();
            $table->text('deskripsi')->nullable();
            $table->text('tujuan')->nullable();
            $table->string('lokasi')->nullable();
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai')->nullable();
            $table->enum('kategori', ['rutin', 'keagamaan', 'keputrian', 'baksos', 'lomba', 'lainnya'])->default('lainnya');
            $table->enum('status', ['direncanakan', 'berjalan', 'selesai', 'batal'])->default('direncanakan');
            $table->string('cover')->nullable();
            $table->timestamps();

            $table->index(['rayon_id', 'tanggal_mulai']);
        });

        // Pivot many-to-many siswa <-> kegiatan (peserta)
        Schema::create('kegiatan_peserta', function (Blueprint $table) {
            $table->foreignId('kegiatan_id')->constrained('kegiatans')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->boolean('hadir')->default(false);
            $table->timestamps();

            $table->primary(['kegiatan_id', 'user_id']);
        });

        Schema::create('galeris', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rayon_id')->nullable()->constrained('rayons')->cascadeOnDelete();
            $table->foreignId('kegiatan_id')->nullable()->constrained('kegiatans')->nullOnDelete();
            $table->string('judul');
            $table->string('file_path');
            $table->enum('tipe', ['foto', 'video'])->default('foto');
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('galeris');
        Schema::dropIfExists('kegiatan_peserta');
        Schema::dropIfExists('kegiatans');
    }
};
