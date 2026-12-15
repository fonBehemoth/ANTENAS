<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('sku', 40)->nullable()->after('slug');
            $table->string('short_description', 400)->nullable()->after('description');
            $table->json('specs')->nullable()->after('short_description');
            $table->boolean('in_stock')->default(true)->after('is_active');
            $table->boolean('is_featured')->default(true)->after('in_stock');
            $table->unsignedInteger('old_price')->nullable()->after('base_price');
            $table->string('meta_title')->nullable();
            $table->string('meta_description', 300)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['sku', 'short_description', 'specs', 'in_stock', 'is_featured', 'old_price', 'meta_title', 'meta_description']);
        });
    }
};
