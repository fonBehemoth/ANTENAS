<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // {ключ групи: [дозволені коди]}. Немає ключа — доступні всі значення; порожній список — параметр не показується.
            $table->json('option_rules')->nullable()->after('freq_any');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('option_rules');
        });
    }
};
