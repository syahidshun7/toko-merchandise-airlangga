<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('product_type', 16)->default('goods');
            $table->string('service_price_type', 16)->default('fixed');
            $table->boolean('service_available')->default(true);
            $table->string('service_duration', 120)->nullable();
            $table->string('service_location', 200)->nullable();
        });
    }
    public function down(): void
    {
        Schema::table('products', fn (Blueprint $table) => $table->dropColumn(['product_type', 'service_price_type', 'service_available', 'service_duration', 'service_location']));
    }
};
