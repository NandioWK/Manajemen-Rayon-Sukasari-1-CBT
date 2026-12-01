<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rayons', function (Blueprint $table) {
            $table->id();
            // FK ke users ditambahkan di migration 000005 (hindari circular dependency)
            $table->unsignedBigInteger('guru_id')->nullable()->index();
            $table->string('name');
            $table->string('slogan')->nullable();
            $table->string('logo')->nullable();
            $table->string('banner')->nullable();
            $table->text('deskripsi')->nullable();
            $table->json('keyakinan')->nullable();
            $table->bigInteger('saldo_kas')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rayons');
    }
};
