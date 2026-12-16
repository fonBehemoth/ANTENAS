<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Задел под зарубежный рынок: цены в других валютах, валюта/страна заказа, платёжный провайдер.
 * Пока витрина работает только в UAH (config/shop.php → enabled_regions).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->json('prices')->nullable()->after('base_price'); // {"EUR": 60, "USD": 65}; нет валюты — не продаётся в регионе
        });
        Schema::table('option_values', function (Blueprint $table) {
            $table->json('price_deltas')->nullable()->after('price_delta'); // {"EUR": 3, "USD": 3}
        });
        Schema::table('orders', function (Blueprint $table) {
            $table->string('currency', 3)->default('UAH')->after('total');
            $table->string('country', 2)->default('UA')->after('currency');
            $table->string('payment_provider', 30)->nullable()->after('payment_status');
            $table->string('payment_ref', 120)->nullable()->after('payment_provider');
        });
    }

    public function down(): void
    {
        Schema::table('orders', fn (Blueprint $t) => $t->dropColumn(['currency', 'country', 'payment_provider', 'payment_ref']));
        Schema::table('option_values', fn (Blueprint $t) => $t->dropColumn('price_deltas'));
        Schema::table('products', fn (Blueprint $t) => $t->dropColumn('prices'));
    }
};
