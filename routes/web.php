<?php

use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\PriceReferenceController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\WorkerTypeController;
use App\Http\Controllers\Admin\WorkerVerificationController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\Orders\ChangeRequestController;
use App\Http\Controllers\Orders\CustomerOrderController;
use App\Http\Controllers\Orders\OfferController;
use App\Http\Controllers\Orders\OrderController;
use App\Http\Controllers\Orders\OrderOfferController;
use App\Http\Controllers\Orders\OrderProgressController;
use App\Http\Controllers\Orders\PaymentController;
use App\Http\Controllers\Orders\ProgressLogController;
use App\Http\Controllers\Orders\ReviewController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Tukang\PortfolioController;
use App\Http\Controllers\WorkerController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LandingController::class, 'index'])->name('home');
Route::get('workers', [WorkerController::class, 'index'])->name('workers.index');
Route::get('workers/{worker}', [WorkerController::class, 'show'])->name('workers.show');

Route::middleware(['guest'])->group(function () {
    Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('login', [LoginController::class, 'login']);

    Route::get('register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('register', [RegisterController::class, 'register']);
});

Route::middleware(['auth'])->group(function () {
    Route::get('profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('logout', [LoginController::class, 'logout'])->name('logout');
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Pesanan: membuat dibatasi untuk pelanggan, melihat untuk pemesan/tukang/admin (OrderPolicy).
    Route::get('workers/{worker}/orders/create', [OrderController::class, 'create'])->name('orders.create');
    Route::post('workers/{worker}/orders', [OrderController::class, 'store'])->name('orders.store');
    Route::get('orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::post('orders/{order}/review', [ReviewController::class, 'store'])->name('orders.review.store');
    Route::get('orders/{order}/offer/edit', [OfferController::class, 'edit'])->name('orders.offer.edit');
    Route::put('orders/{order}/offer', [OfferController::class, 'update'])->name('orders.offer.update');
    Route::post('orders/{order}/offer/accept', [OrderOfferController::class, 'accept'])->name('orders.offer.accept');
    Route::post('orders/{order}/payments', [PaymentController::class, 'store'])->name('orders.payments.store');
    Route::post('orders/{order}/payments/{payment}/confirm', [PaymentController::class, 'confirm'])->name('orders.payments.confirm');
    Route::post('orders/{order}/start', [OrderProgressController::class, 'start'])->name('orders.start');
    Route::post('orders/{order}/complete', [OrderProgressController::class, 'complete'])->name('orders.complete');
    Route::post('orders/{order}/change-requests', [ChangeRequestController::class, 'store'])->name('orders.change-requests.store');
    Route::post('orders/{order}/change-requests/{changeRequest}/approve', [ChangeRequestController::class, 'approve'])->name('orders.change-requests.approve');
    Route::post('orders/{order}/change-requests/{changeRequest}/reject', [ChangeRequestController::class, 'reject'])->name('orders.change-requests.reject');
    Route::post('orders/{order}/progress', [ProgressLogController::class, 'store'])->name('orders.progress.store');
});

Route::middleware(['auth', 'roles:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('dashboard', [DashboardController::class, 'admin'])->name('dashboard');
    Route::resource('users', UserController::class);
    Route::post('workers/{worker}/verify', [WorkerVerificationController::class, 'verify'])->name('workers.verify');
    Route::resource('worker-types', WorkerTypeController::class);
    Route::resource('price-references', PriceReferenceController::class);
    Route::get('orders', [AdminOrderController::class, 'index'])->name('orders.index');
});

Route::middleware(['auth', 'roles:tukang'])->prefix('tukang')->name('tukang.')->group(function () {
    Route::get('dashboard', [DashboardController::class, 'tukang'])->name('dashboard');
    Route::resource('portfolios', PortfolioController::class);
});

Route::middleware(['auth', 'roles:pelanggan'])->prefix('pelanggan')->name('pelanggan.')->group(function () {
    Route::get('dashboard', [DashboardController::class, 'pelanggan'])->name('dashboard');
    Route::get('orders', [CustomerOrderController::class, 'index'])->name('orders.index');
});
