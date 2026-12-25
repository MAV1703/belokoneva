<?php

use App\Http\Controllers\ProductController;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Facades\Route;

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

require __DIR__.'/auth.php';

Route::get('/', [ProductController::class, 'showProducts'])->name('main');

Route::get('/catalog', function () {
    return view('catalog', ['title' => 'Каталог — Анна Белоконева']);
})->name('catalog');

Route::get('/catalog/{category:slug}', function (Category $category) {
    return view('catalog', [
        'title' => $category->name.' — Каталог — Анна Белоконева',
        'category' => $category,
    ]);
})->name('catalog.category');
Route::get('/product/{product:slug}', function (Product $product) {
    return view('product', [
        'title' => $product->name.' — Анна Белоконева',
        'product' => $product,
    ]);
})->name('product.show');

Route::get('/basket', function () {
    return view('basket', ['title' => 'Корзина — Анна Белоконева']);
})->name('basket');

Route::get('/orders', function () {
    return view('my-orders', ['title' => 'Мои заказы — Анна Белоконева']);
})->name('orders');

Route::view('/offer', 'publicOffer', ['title' => 'Договор оферты — Анна Белоконева'])->name('offer');
Route::view('/privacy', 'privacyPolicy', ['title' => 'Политика конфиденциальности — Анна Белоконева'])->name('privacy');

Route::get('/admin', function () {
    return view('adminPanel', ['title' => 'Панель управления']);
})->middleware(['auth', 'admin'])->name('adminPanel');

Route::get('/admin/orders', function () {
    return view('admin-orders', ['title' => 'Заказы — Анна Белоконева']);
})->middleware(['auth', 'admin'])->name('admin.orders');
