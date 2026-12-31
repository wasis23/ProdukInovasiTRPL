<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('dosens', function (Blueprint $table) {
            $table->json('education_background')->nullable();
            $table->json('certifications')->nullable();
            $table->json('research_interests')->nullable();
            $table->json('courses')->nullable();
            $table->json('grants')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('dosens', function (Blueprint $table) {
            $table->dropColumn([
                'education_background',
                'certifications',
                'research_interests',
                'courses',
                'grants',
            ]);
        });
    }
};
