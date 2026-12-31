<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->string('tentang_accreditation')->nullable();
            $table->string('tentang_degree')->nullable();
            $table->string('tentang_video_url')->nullable();
            $table->string('tentang_video_caption')->nullable();
            $table->text('tentang_vision')->nullable();
            $table->json('tentang_missions')->nullable();
            $table->json('tentang_goals')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn([
                'tentang_accreditation',
                'tentang_degree',
                'tentang_video_url',
                'tentang_video_caption',
                'tentang_vision',
                'tentang_missions',
                'tentang_goals',
            ]);
        });
    }
};
