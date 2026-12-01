<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('alumnis', function (Blueprint $table) {
            $table->string('linkedin_url')->nullable()->after('kontak');
            $table->boolean('is_mentor')->default(false)->after('testimoni');
            $table->string('topik_mentoring')->nullable()->after('is_mentor');
            $table->string('tracer_token', 64)->nullable()->unique()->after('topik_mentoring');
            $table->dateTime('tracer_updated_at')->nullable()->after('tracer_token');
        });
    }

    public function down(): void
    {
        Schema::table('alumnis', function (Blueprint $table) {
            $table->dropUnique(['tracer_token']);
            $table->dropColumn([
                'linkedin_url',
                'is_mentor',
                'topik_mentoring',
                'tracer_token',
                'tracer_updated_at',
            ]);
        });
    }
};
