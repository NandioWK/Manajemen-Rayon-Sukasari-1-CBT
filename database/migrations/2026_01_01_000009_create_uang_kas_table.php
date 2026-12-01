<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('uang_kas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rayon_id')->constrained('rayons')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete(); // pembayar (null = pengeluaran)
            $table->foreignId('kategori_kas_id')->nullable()->constrained('kategori_kas')->nullOnDelete();
            $table->enum('type', ['masuk', 'keluar']);
            $table->unsignedInteger('amount'); // minimal 1000 (divalidasi di Form Request)
            $table->text('description');       // minimal 10 karakter (divalidasi di Form Request)
            $table->date('date');
            $table->string('proof_file')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['rayon_id', 'date']);
            $table->index('type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('uang_kas');
    }
};
