<?php

use App\Http\Controllers\ShopController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ShopController::class, 'index'])->name('home');

// Не больше 5 заказов в минуту с одного IP: защита от спама.
Route::post('/order', [ShopController::class, 'order'])->middleware('throttle:5,1')->name('order');
