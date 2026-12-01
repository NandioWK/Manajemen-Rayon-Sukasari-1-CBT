<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('jadwal_pikets', function (Blueprint $table) {
            $table->json('tugas_selesai')->nullable()->after('proof_file');
            $table->text('catatan_kegiatan')->nullable()->after('tugas_selesai');
        });
    }

    public function down(): void
    {
        Schema::table('jadwal_pikets', function (Blueprint $table) {
            $table->dropColumn(['tugas_selesai', 'catatan_kegiatan']);
        });
    }
};
