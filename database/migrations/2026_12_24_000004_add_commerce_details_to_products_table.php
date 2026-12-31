<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->unsignedBigInteger('price')->nullable();
            $table->string('price_unit', 80)->nullable();
            $table->longText('technical_specifications')->nullable();
            $table->longText('order_shipping_info')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn([
                'price',
                'price_unit',
                'technical_specifications',
                'order_shipping_info',
            ]);
        });
    }
};
