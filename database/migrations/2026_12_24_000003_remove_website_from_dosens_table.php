<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('dosens', 'website')) {
            Schema::table('dosens', function (Blueprint $table) {
                $table->dropColumn('website');
            });
        }
    }

    public function down(): void
    {
        if (! Schema::hasColumn('dosens', 'website')) {
            Schema::table('dosens', function (Blueprint $table) {
                $table->string('website')->nullable();
            });
        }
    }
};
