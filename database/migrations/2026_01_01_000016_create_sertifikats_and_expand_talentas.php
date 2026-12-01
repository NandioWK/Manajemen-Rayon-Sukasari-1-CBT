<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sertifikats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('nama');
            $table->string('penerbit');
            $table->string('nomor_sertifikat')->nullable();
            $table->string('jenis')->default('kompetensi'); // kompetensi, pelatihan, bahasa, organisasi, magang, kejuaraan, lainnya
            $table->date('tanggal_terbit');
            $table->date('berlaku_sampai')->nullable();
            $table->string('file_url')->nullable();
            $table->string('status')->default('pending'); // pending, verified, rejected
            $table->text('catatan')->nullable();
            $table->timestamps();

            $table->index('user_id');
            $table->index('status');
            $table->index('jenis');
        });

        Schema::table('talentas', function (Blueprint $table) {
            $table->string('status_ketersediaan')->default('tersedia')->after('is_featured'); // tersedia, tidak_tersedia, sedang_pkl
            $table->json('peluang_dicari')->nullable()->after('status_ketersediaan'); // ['pkl', 'magang', 'fulltime', 'parttime', 'freelance']
        });
    }

    public function down(): void
    {
        Schema::table('talentas', function (Blueprint $table) {
            $table->dropColumn(['status_ketersediaan', 'peluang_dicari']);
        });

        Schema::dropIfExists('sertifikats');
    }
};

