<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\PemesananController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SocialiteController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\WebhookController;
use Illuminate\Support\Facades\Broadcast;

// USER ROUTES
Route::get('/', [UserController::class, 'showLoginForm'])->name('user.login');
Route::get('/home-page', [UserController::class, 'home'])->name('user.home');
Route::get('/about-us', [UserController::class, 'aboutUs'])->name('user.about');
Route::get('/services', [UserController::class, 'services'])->name('user.services');
Route::get('/menu', [UserController::class, 'showMenu'])->name('user.menu');
Route::get('/menu/{produk}', [UserController::class, 'showProductDetail'])->name('user.product.detail');
Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{artikel:slug}', [BlogController::class, 'show'])->name('blog.show');
Route::get('/konsultasi', [UserController::class, 'showKonsultasiPage'])->name('user.konsultasi');
Route::get('/customize', [UserController::class, 'showCustomizePage'])->name('user.customize');
Route::get('/gallery', [UserController::class, 'showGalleryPage'])->name('user.gallery');

Route::middleware('guest:web')->group(function () {
    Route::post('/', [UserController::class, 'login'])->name('user.login.submit');
    Route::get('/signup', [UserController::class, 'showSignupForm'])->name('user.signup');
    Route::post('/signup', [AuthController::class, 'processSignup'])->name('user.signup.process');
    Route::get('/guest', [UserController::class, 'guestLogin'])->name('user.guest');
    Route::get('/auth/google/redirect', [SocialiteController::class, 'redirect'])->name('google.redirect');
    Route::get('/auth/google/callback', [SocialiteController::class, 'callback'])->name('google.callback');
    Route::post('/customize/checkout', [UserController::class, 'createPemesananFromCustomize'])->name('user.pemesanan.create.customize');
});

Route::middleware('pelanggan.auth')->group(function () {
    Route::post('/logout', [UserController::class, 'logout'])->name('user.logout');
    Route::get('/profil', [UserController::class, 'showProfileForm'])->name('user.profile');
    Route::post('/profil', [UserController::class, 'updateProfile'])->name('user.profile.update');
    Route::get('/chat', [ChatController::class, 'chatWithAdmin'])->name('user.chat');
    Route::post('/chat/send', [ChatController::class, 'sendByUser'])->name('chat.send')->middleware('auth:pelanggan');
    Route::get('/chat/fetch/{conversationId}', [ChatController::class, 'fetchNewMessagesUser'])->name('chat.fetch.user');
    Route::get('/checkout/{pemesanan}', [UserController::class, 'showCheckoutPage'])->name('user.checkout');
    Route::post('/checkout/{pemesanan}', [UserController::class, 'processCheckout'])->name('user.checkout.process');
    Route::get('/konfirmasi/{pemesanan}', [UserController::class, 'showConfirmationPage'])->name('user.checkout.confirmation');
    Route::post('/pesan/{produk}', [UserController::class, 'createPemesanan'])->name('user.pemesanan.create');
    Route::get('/pesanan/{pemesanan}', [UserController::class, 'showOrderDetail'])->name('user.order.detail');
    Route::get('/pesananku', [UserController::class, 'showOrderHistory'])->name('user.orders.index');
    Route::get('/payment/finish', [UserController::class, 'paymentCallback'])->name('user.payment.finish');
});

// ADMIN ROUTES
Route::prefix('admin')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
        Route::post('/login', [AuthController::class, 'login']);
    });
    Route::middleware('admin.auth')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/dashboard/chart-data', [DashboardController::class, 'getChartData'])->name('admin.chart.data');
        Route::get('/dashboard/export', [DashboardController::class, 'exportReport'])->name('admin.report.export');
        Route::get('/dashboard/order/{id}', [DashboardController::class, 'getOrderDetail'])->name('admin.order.detail');
        Route::post('/logout', [AuthController::class, 'logout'])->name('admin.logout');
        Route::get('/chat/{conversation?}', [ChatController::class, 'adminChatIndex'])->name('chat.index');
        Route::resource('kategori', KategoriController::class);
        Route::resource('pelanggan', PelangganController::class);
        Route::resource('pemesanan', PemesananController::class);
        Route::post('/chat/send', [ChatController::class, 'sendByAdmin'])->name('admin.chat.send')->middleware('admin.auth');
        Route::get('/admin/chat/fetch/{conversationId}', [ChatController::class, 'fetchNewMessagesAdmin'])->name('chat.fetch.admin');
        Route::post('/pemesanan/{pemesanan}/update-status', [PemesananController::class, 'updateStatus'])->name('admin.pemesanan.updateStatus');
        Route::get('produk/data', [ProdukController::class, 'getProdukData'])->name('produk.data');
        Route::get('produk/export-excel', [ProdukController::class, 'exportExcel'])->name('produk.export.excel');
        Route::resource('produk', ProdukController::class);
    });
});

// BROADCASTING ROUTE
Broadcast::routes();
// API Routes untuk RajaOngkir (dipanggil via AJAX)
Route::get('/api/cities', [UserController::class, 'getCitiesByProvince'])->name('api.cities');
Route::post('/api/shipping-cost', [UserController::class, 'calculateShippingCost'])->name('api.shipping.cost');
Route::post('/webhook/midtrans', [WebhookController::class, 'handle'])->name('webhook.midtrans');