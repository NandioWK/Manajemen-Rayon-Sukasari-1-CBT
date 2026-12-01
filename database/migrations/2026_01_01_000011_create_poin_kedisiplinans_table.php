<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('poin_kedisiplinans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('kategori_pelanggaran_id')->nullable()->constrained('kategori_pelanggarans')->nullOnDelete();
            $table->enum('type', ['prestasi', 'pelanggaran']);
            $table->string('title');
            $table->text('description');
            $table->integer('point_value'); // negatif untuk pelanggaran
            $table->boolean('send_wa')->default(false);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index('type');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('poin_kedisiplinans');
    }
};
