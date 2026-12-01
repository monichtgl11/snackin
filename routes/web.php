<?php

use App\Http\Controllers\{AuthController, CartController, ChatController, CheckoutController, DisputeController, HomeController, NotificationController, OrderController, PaymentController, ProfileController, ReviewController};
use App\Http\Controllers\Admin;
use App\Http\Controllers\Seller;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/promo', [HomeController::class, 'promo'])->name('promo');
Route::get('/produk-feed', [HomeController::class, 'feed'])->name('products.feed');
Route::post('/cari-foto', [App\Http\Controllers\PhotoSearchController::class, 'search'])->name('photo.search');
Route::get('/produk/{product}', [HomeController::class, 'product'])->name('product.show');
Route::get('/toko/{store}', [HomeController::class, 'store'])->name('store.show');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'registerForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Verifikasi email akun (link bertanda tangan, tanpa perlu login).
Route::get('/verifikasi/email', [AuthController::class, 'verificationNotice'])->name('verification.notice');
Route::post('/verifikasi/email/kirim-ulang', [AuthController::class, 'resendVerification'])
    ->middleware('throttle:5,1')->name('verification.send');
Route::get('/verifikasi/email/{user}', [AuthController::class, 'verifyEmail'])->name('verification.verify');

// Webhook Midtrans (tanpa CSRF & tanpa auth; divalidasi lewat signature)
Route::post('/midtrans/notification', [PaymentController::class, 'notification']);

Route::middleware('auth')->group(function () {
    Route::get('/chat', [ChatController::class, 'index'])->name('chat');
    Route::get('/chat/{conversation}/poll', [ChatController::class, 'poll'])->name('chat.poll');
    Route::post('/chat/toko/{store}', [ChatController::class, 'withStore'])->name('chat.withStore');
    Route::post('/chat/bantuan', [ChatController::class, 'withAdmin'])->name('chat.withAdmin');
    Route::post('/chat/{conversation}', [ChatController::class, 'send'])->name('chat.send');
    Route::post('/chat/{conversation}/tutup', [ChatController::class, 'close'])->name('chat.close');

    Route::get('/notifikasi', [NotificationController::class, 'index'])->name('notifications.index');
    Route::patch('/notifikasi/{notification}', [NotificationController::class, 'read'])->name('notifications.read');
    Route::post('/notifikasi/baca-semua', [NotificationController::class, 'read-all'])->name('notifications.read-all');

    // Pengaturan akun & password dipakai pembeli dan penjual, jadi cukup auth.
    Route::get('/profil', [ProfileController::class, 'index'])->name('profile.index');
    Route::patch('/profil', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profil/password/otp', [ProfileController::class, 'sendPasswordOtp'])->name('profile.password.otp');
    Route::put('/profil/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::post('/profil/alamat', [ProfileController::class, 'storeAddress'])->name('profile.addresses.store');
    Route::patch('/profil/alamat/{address}', [ProfileController::class, 'updateAddress'])->name('profile.addresses.update');
    Route::post('/profil/alamat/{address}/utama', [ProfileController::class, 'defaultAddress'])->name('profile.addresses.default');
    Route::delete('/profil/alamat/{address}', [ProfileController::class, 'destroyAddress'])->name('profile.addresses.destroy');
});

Route::middleware(['auth', 'role:customer'])->group(function () {
    Route::get('/keranjang', [CartController::class, 'index'])->name('cart.index');
    Route::post('/keranjang/{product}', [CartController::class, 'add'])->name('cart.add');
    Route::patch('/keranjang/item/{id}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/keranjang/item/{id}', [CartController::class, 'destroy'])->name('cart.destroy');
    Route::post('/wishlist/{product}', [CartController::class, 'wishlist'])->name('wishlist.toggle');

    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
    Route::get('/bayar/{code}', [CheckoutController::class, 'pay'])->name('checkout.pay');
    Route::post('/bayar/{code}/sync', [CheckoutController::class, 'sync'])->name('checkout.sync');
    Route::post('/bayar/{code}/simulate', [CheckoutController::class, 'simulate'])->name('checkout.simulate');

    Route::get('/pesanan', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/pesanan/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::post('/pesanan/{order}/batalkan', [OrderController::class, 'cancel'])->name('orders.cancel');
    Route::post('/pesanan/{order}/selesai', [OrderController::class, 'complete'])->name('orders.complete');
    Route::post('/pesanan/{order}/ulasan', [OrderController::class, 'review'])->name('orders.review');

    Route::get('/sengketa', [DisputeController::class, 'index'])->name('disputes.index');
    Route::get('/pesanan/{order}/sengketa', [DisputeController::class, 'create'])->name('disputes.create');
    Route::post('/pesanan/{order}/sengketa', [DisputeController::class, 'store'])->name('disputes.store');
    Route::get('/sengketa/{dispute}', [DisputeController::class, 'show'])->name('disputes.show');

    Route::get('/ulasan', [ReviewController::class, 'index'])->name('reviews.index');
    Route::post('/ulasan/marketplace', [ReviewController::class, 'storeMarketplace'])->name('reviews.marketplace.store');
});

Route::prefix('seller')->name('seller.')->middleware(['auth', 'role:seller'])->group(function () {
    Route::get('/', [Seller\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/toko', [Seller\StoreController::class, 'edit'])->name('store.edit');
    Route::put('/toko', [Seller\StoreController::class, 'update'])->name('store.update');

    Route::middleware('store.approved')->group(function () {
        Route::get('/laporan', [Seller\ReportController::class, 'index'])->name('reports');
        Route::resource('products', Seller\ProductController::class)->except('show');
        Route::get('/orders', [Seller\OrderController::class, 'index'])->name('orders.index');
        Route::post('/orders/{order}', [Seller\OrderController::class, 'update'])->name('orders.update');
    });
});

Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/stores', [Admin\StoreController::class, 'index'])->name('stores.index');
    Route::get('/stores/create', [Admin\StoreController::class, 'create'])->name('stores.create');
    Route::post('/stores', [Admin\StoreController::class, 'store'])->name('stores.store');
    Route::get('/stores/{store}', [Admin\StoreController::class, 'show'])->name('stores.show');
    Route::get('/stores/{store}/edit', [Admin\StoreController::class, 'edit'])->name('stores.edit');
    Route::put('/stores/{store}', [Admin\StoreController::class, 'update'])->name('stores.update');
    Route::delete('/stores/{store}', [Admin\StoreController::class, 'destroy'])->name('stores.destroy');
    Route::post('/stores/{store}', [Admin\DashboardController::class, 'setStoreStatus'])->name('stores.status');
    Route::post('/stores/{store}/official', [Admin\DashboardController::class, 'toggleOfficial'])->name('stores.official');
    Route::get('/users', [Admin\DashboardController::class, 'users'])->name('users');
    Route::post('/users/{user}/toggle', [Admin\DashboardController::class, 'toggleUser'])->name('users.toggle');
    Route::get('/categories', [Admin\CategoryController::class, 'index'])->name('categories');
    Route::post('/categories', [Admin\CategoryController::class, 'store'])->name('categories.store');
    Route::delete('/categories/{category}', [Admin\CategoryController::class, 'destroy'])->name('categories.destroy');

    Route::get('/moderasi/produk', [Admin\ModerationController::class, 'products'])->name('moderation.products');
    Route::patch('/moderasi/produk/{product}', [Admin\ModerationController::class, 'toggleProduct'])->name('moderation.products.toggle');
    Route::delete('/moderasi/produk/{product}', [Admin\ModerationController::class, 'destroyProduct'])->name('moderation.products.destroy');
    Route::get('/moderasi/ulasan', [Admin\ModerationController::class, 'reviews'])->name('moderation.reviews');
    Route::patch('/moderasi/ulasan/{review}', [Admin\ModerationController::class, 'toggleReview'])->name('moderation.reviews.toggle');
    Route::delete('/moderasi/ulasan/{review}', [Admin\ModerationController::class, 'destroyReview'])->name('moderation.reviews.destroy');
    Route::patch('/moderasi/ulasan-marketplace/{marketplaceReview}', [Admin\ModerationController::class, 'toggleMarketplaceReview'])->name('moderation.marketplace.toggle');
    Route::delete('/moderasi/ulasan-marketplace/{marketplaceReview}', [Admin\ModerationController::class, 'destroyMarketplaceReview'])->name('moderation.marketplace.destroy');

    Route::get('/sengketa', [Admin\DisputeController::class, 'index'])->name('disputes.index');
    Route::get('/sengketa/{dispute}', [Admin\DisputeController::class, 'show'])->name('disputes.show');
    Route::patch('/sengketa/{dispute}/keputusan', [Admin\DisputeController::class, 'decide'])->name('disputes.decide');

    Route::get('/komisi', [Admin\CommissionController::class, 'index'])->name('commissions.index');
    Route::patch('/komisi/rate', [Admin\CommissionController::class, 'updateRate'])->name('commissions.rate');

    Route::get('/promosi', [Admin\PromotionController::class, 'index'])->name('promotions');
    Route::post('/promosi/flash', [Admin\PromotionController::class, 'storeFlash'])->name('promotions.flash.store');
    Route::patch('/promosi/flash/{flashSale}', [Admin\PromotionController::class, 'toggleFlash'])->name('promotions.flash.toggle');
    Route::delete('/promosi/flash/{flashSale}', [Admin\PromotionController::class, 'destroyFlash'])->name('promotions.flash.destroy');
    Route::post('/promosi/voucher', [Admin\PromotionController::class, 'storeCoupon'])->name('promotions.coupon.store');
    Route::patch('/promosi/voucher/{coupon}', [Admin\PromotionController::class, 'toggleCoupon'])->name('promotions.coupon.toggle');
    Route::delete('/promosi/voucher/{coupon}', [Admin\PromotionController::class, 'destroyCoupon'])->name('promotions.coupon.destroy');
    Route::post('/promosi/banner', [Admin\PromotionController::class, 'storeBanner'])->name('promotions.banner.store');
    Route::patch('/promosi/banner/{banner}', [Admin\PromotionController::class, 'toggleBanner'])->name('promotions.banner.toggle');
    Route::delete('/promosi/banner/{banner}', [Admin\PromotionController::class, 'destroyBanner'])->name('promotions.banner.destroy');
});
