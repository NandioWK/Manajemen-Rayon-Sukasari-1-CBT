<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rombels', function (Blueprint $table) {
            $table->id();
            $table->foreignId('jurusan_id')->constrained('jurusans')->cascadeOnDelete();
            $table->string('nama')->unique(); // contoh: PPLG XI-3
            $table->enum('tingkat', ['10', '11', '12']);
            $table->timestamps();

            $table->index(['jurusan_id', 'tingkat']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rombels');
    }
};
