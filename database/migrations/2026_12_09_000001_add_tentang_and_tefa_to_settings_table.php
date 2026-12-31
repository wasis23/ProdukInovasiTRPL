<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->string('tentang_title')->nullable()->after('tiktok_url');
            $table->text('tentang_description')->nullable()->after('tentang_title');
            $table->string('tentang_image')->nullable()->after('tentang_description');
            $table->string('tefa_title')->nullable()->after('tentang_image');
            $table->text('tefa_description')->nullable()->after('tefa_title');
            $table->string('tefa_image')->nullable()->after('tefa_description');
        });
    }

    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn([
                'tentang_title',
                'tentang_description',
                'tentang_image',
                'tefa_title',
                'tefa_description',
                'tefa_image',
            ]);
        });
    }
};
