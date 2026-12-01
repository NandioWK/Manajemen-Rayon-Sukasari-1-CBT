<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('rayons', function (Blueprint $table) {
            $table->foreign('guru_id')->references('id')->on('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        if (Schema::getConnection()->getDriverName() === 'sqlite') {
            return; // SQLite tidak mendukung drop foreign key; tabel akan di-drop oleh migration rayons.
        }

        Schema::table('rayons', function (Blueprint $table) {
            $table->dropForeign(['guru_id']);
        });
    }
};
