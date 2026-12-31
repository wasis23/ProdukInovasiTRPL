<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('dosens', function (Blueprint $table) {
            $table->json('publications')->nullable();
            $table->json('intellectual_properties')->nullable();
            $table->json('researches')->nullable();
            $table->json('community_services')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('dosens', function (Blueprint $table) {
            $table->dropColumn([
                'publications',
                'intellectual_properties',
                'researches',
                'community_services',
            ]);
        });
    }
};
