<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('prestasis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('judul');
            $table->enum('tingkat', ['sekolah', 'kota', 'provinsi', 'nasional', 'internasional']);
            $table->enum('kategori', ['akademik', 'non_akademik']);
            $table->string('peringkat')->nullable();
            $table->date('tanggal');
            $table->string('penyelenggara')->nullable();
            $table->string('sertifikat')->nullable();
            $table->enum('status_verifikasi', ['pending', 'verified', 'rejected'])->default('pending');
            $table->timestamps();

            $table->index('tingkat');
            $table->index('status_verifikasi');
        });

        Schema::create('talentas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->string('headline')->nullable();
            $table->text('bio')->nullable();
            $table->json('keahlian')->nullable();
            $table->string('minat')->nullable();
            $table->string('portofolio_url')->nullable();
            $table->string('github')->nullable();
            $table->string('linkedin')->nullable();
            $table->boolean('is_verified')->default(false);
            $table->boolean('is_featured')->default(false);
            $table->timestamps();
        });

        Schema::create('talenta_karyas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('talenta_id')->constrained('talentas')->cascadeOnDelete();
            $table->string('judul');
            $table->text('deskripsi')->nullable();
            $table->string('gambar')->nullable();
            $table->string('link')->nullable();
            $table->timestamps();
        });

        Schema::create('alumnis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rayon_id')->nullable()->constrained('rayons')->nullOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('nama');
            $table->year('angkatan_lulus');
            $table->foreignId('jurusan_id')->nullable()->constrained('jurusans')->nullOnDelete();
            $table->enum('status', ['kuliah', 'kerja', 'wirausaha', 'belum'])->default('belum');
            $table->string('instansi')->nullable();
            $table->string('posisi')->nullable();
            $table->string('kota')->nullable();
            $table->string('kontak')->nullable();
            $table->text('testimoni')->nullable();
            $table->timestamps();

            $table->index('angkatan_lulus');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alumnis');
        Schema::dropIfExists('talenta_karyas');
        Schema::dropIfExists('talentas');
        Schema::dropIfExists('prestasis');
    }
};
