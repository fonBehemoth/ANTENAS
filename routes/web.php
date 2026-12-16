<?php

use App\Http\Controllers\ContentController;
use App\Http\Controllers\ShopController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ShopController::class, 'home'])->name('home');
Route::get('/antenny', [ShopController::class, 'catalog'])->name('catalog');
Route::get('/antenny/{product:slug}', [ShopController::class, 'product'])->name('product');
Route::post('/antenny/{product:slug}/vidguk', [ShopController::class, 'review'])->middleware('throttle:3,10')->name('review');
Route::get('/poshuk', [ShopController::class, 'search'])->name('search');
Route::get('/koshyk', [ShopController::class, 'cart'])->name('cart');
Route::get('/obrane', [ShopController::class, 'favorites'])->name('favorites');
Route::get('/blog', [ContentController::class, 'blog'])->name('blog');
Route::get('/blog/{post:slug}', [ContentController::class, 'post'])->name('post');

Route::get('/kastomni-anteny', [ShopController::class, 'custom'])->name('custom');
Route::post('/kastomni-anteny', [ShopController::class, 'customRequest'])->middleware('throttle:3,10')->name('custom.request');

// Не більше 5 замовлень на хвилину з однієї IP: захист від спаму.
Route::post('/order', [ShopController::class, 'order'])->middleware('throttle:5,1')->name('order');

// Інформаційні сторінки (про нас, оплата і доставка тощо) — остання, щоб не перехоплювати інші адреси.
Route::get('/{slug}', [ContentController::class, 'page'])->where('slug', '(?!admin|livewire|filament|storage|up$)[a-z0-9\-]+')->name('page');
