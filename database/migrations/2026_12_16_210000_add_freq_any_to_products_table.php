<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // true: «Частоти» — це межі (мін і макс), покупець вводить будь-яку частоту між ними.
            $table->boolean('freq_any')->default(false)->after('frequencies');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('freq_any');
        });
    }
};
