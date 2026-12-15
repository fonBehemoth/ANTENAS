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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('number', 20)->unique();
            $table->string('name');
            $table->string('phone', 40);
            $table->string('city');
            $table->string('delivery_point');
            $table->text('comment')->nullable();
            $table->json('items');
            $table->unsignedInteger('total');
            $table->string('status', 20)->default('new')->index();
            $table->string('payment_status', 20)->default('unpaid');
            $table->string('ttn', 40)->nullable();
            $table->text('admin_note')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
