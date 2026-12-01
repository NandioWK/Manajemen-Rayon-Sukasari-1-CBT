<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('struktur_pengurus', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rayon_id')->constrained('rayons')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->enum('jabatan', ['ketua', 'wakil', 'sekretaris', 'bendahara', 'koordinator_piket', 'humas']);
            $table->string('periode', 20); // contoh: 2026/2027
            $table->timestamps();

            $table->unique(['rayon_id', 'user_id', 'jabatan', 'periode'], 'struktur_unik');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('struktur_pengurus');
    }
};
