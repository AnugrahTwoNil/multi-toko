<?php

use App\Http\Controllers\{AccountController, Admin, BlogController, CartController, GalleryController, MarketplaceController, PortfolioController, ProfileController, SellerController};
use Illuminate\Support\Facades\Route;

Route::get('/', [MarketplaceController::class, 'index'])->name('home');
Route::get('/marketplace', [MarketplaceController::class, 'index'])->name('marketplace.index');
Route::get('/marketplace/{slug}', [MarketplaceController::class, 'show'])->name('marketplace.show');
Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');
Route::get('/portfolios', [PortfolioController::class, 'index'])->name('portfolio.index');
Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery.index');
Route::get('/gallery/{gallery:slug}', [GalleryController::class, 'show'])->name('gallery.show');

Route::get('/keranjang', [CartController::class, 'index'])->name('cart.index');
Route::post('/keranjang/{id}', [CartController::class, 'update'])->name('cart.update');

Route::middleware('guest')->group(function () {
    Route::get('/daftar', [AccountController::class, 'create'])->name('daftar');
    Route::post('/daftar', [AccountController::class, 'store'])->middleware('throttle:5,1')->name('daftar.store');
    Route::get('/daftar-toko', [AccountController::class, 'create'])->name('daftar.toko');
    Route::post('/daftar-toko', [AccountController::class, 'store'])->middleware('throttle:5,1')->name('daftar.toko.store');
});

Route::middleware(['login.alert', 'role:buyer'])->group(function () {
    Route::get('/checkout', [CartController::class, 'checkout'])->name('checkout');
    Route::post('/checkout', [CartController::class, 'place'])->name('checkout.place');
    Route::get('/pesanan-saya', [CartController::class, 'mine'])->name('orders.mine');
});

Route::get('/admin/dashboard', [Admin\DashboardController::class, 'index'])->middleware('auth')->name('dashboard');

Route::middleware(['auth', 'role:seller'])->prefix('toko')->name('seller.')->controller(SellerController::class)->group(function () {
    Route::get('produk', 'index')->name('products');
    Route::get('produk/tambah', 'create')->name('create');
    Route::post('produk', 'save')->name('store');
    Route::get('produk/{id}', 'edit')->name('edit');
    Route::post('produk/{id}', 'save')->name('update');
    Route::delete('produk/{id}', 'destroy')->name('destroy');
    Route::get('pesanan', 'orders')->name('orders');
    Route::post('pesanan/{id}', 'advance')->name('advance');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('posts', Admin\PostController::class)->except('show');
    Route::resource('portfolios', Admin\PortfolioController::class)->except('show');
    Route::resource('galleries', Admin\GalleryController::class)->except('show');
    Route::resource('clients', Admin\ClientController::class)->except('show');
    Route::delete('galleries/images/{image}', [Admin\GalleryController::class, 'destroyImage'])->name('galleries.images.destroy');
    Route::get('stores', [Admin\StoreController::class, 'index'])->name('stores.index');
    Route::post('stores/{store}', [Admin\StoreController::class, 'update'])->name('stores.update');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
