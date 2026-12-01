<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jurnal_bimbingans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete(); // siswa
            $table->foreignId('guru_id')->constrained('users')->cascadeOnDelete();
            $table->date('tanggal');
            $table->string('topik');
            $table->text('masalah');
            $table->text('solusi')->nullable();
            $table->text('tindak_lanjut')->nullable();
            $table->enum('status', ['open', 'selesai'])->default('open');
            $table->boolean('is_private')->default(false);
            $table->timestamps();

            $table->index('tanggal');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jurnal_bimbingans');
    }
};
