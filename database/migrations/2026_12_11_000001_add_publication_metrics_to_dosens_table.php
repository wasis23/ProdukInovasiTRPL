<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('dosens', function (Blueprint $table) {
            $table->string('sinta_id')->nullable();
            $table->unsignedInteger('sinta_score')->nullable();
            $table->unsignedInteger('google_scholar_h_index')->nullable();
            $table->unsignedInteger('scopus_h_index')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('dosens', function (Blueprint $table) {
            $table->dropColumn([
                'sinta_id',
                'sinta_score',
                'google_scholar_h_index',
                'scopus_h_index',
            ]);
        });
    }
};
