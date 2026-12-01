<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('struktur_pengurus', function (Blueprint $table) {
            $table->string('jabatan', 50)->change();
        });
    }

    public function down(): void
    {
        Schema::table('struktur_pengurus', function (Blueprint $table) {
            $table->enum('jabatan', ['ketua', 'wakil', 'sekretaris', 'bendahara', 'koordinator_piket', 'humas'])->change();
        });
    }
};

