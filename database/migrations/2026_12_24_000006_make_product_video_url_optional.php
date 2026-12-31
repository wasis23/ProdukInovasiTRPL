<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('youtube_url')->nullable()->change();
        });
    }

    public function down(): void
    {
        DB::table('products')
            ->whereNull('youtube_url')
            ->update(['youtube_url' => '']);

        Schema::table('products', function (Blueprint $table) {
            $table->string('youtube_url')->nullable(false)->change();
        });
    }
};
