<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengumumans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rayon_id')->constrained('rayons')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete(); // pembuat
            $table->string('title');
            $table->text('content');
            $table->enum('priority', ['biasa', 'penting', 'darurat'])->default('biasa');
            $table->boolean('is_pinned')->default(false);
            $table->timestamp('published_at')->nullable();
            $table->timestamp('expired_at')->nullable();
            $table->string('attachment')->nullable();
            $table->timestamps();

            $table->index(['rayon_id', 'published_at']);
            $table->index('priority');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengumumans');
    }
};
