<?php

use App\Comic\Payments\Http\CatalogueController;
use App\Comic\Payments\Http\CheckoutController;
use App\Comic\Payments\Http\ComicPaymentWebhookController;
use App\Comic\Payments\Http\GrantAdminController;
use App\Comic\Payments\Http\OfferingAdminController;
use App\Comic\Payments\Http\OrderAdminController;
use App\Comic\Payments\Http\PurchaseController;
use App\Comic\Payments\Http\RevenueController;
use Illuminate\Support\Facades\Route;

Route::get('/comic/services', [CatalogueController::class, 'index'])->name('comic.services');

Route::post('/comic/payments/mpesa/callback', [ComicPaymentWebhookController::class, 'mpesa'])
    ->name('comic.payments.mpesa.callback');
Route::post('/comic/payments/card/webhook', [ComicPaymentWebhookController::class, 'card'])
    ->name('comic.payments.card.webhook');
Route::post('/comic/payments/fake/webhook', [ComicPaymentWebhookController::class, 'fake'])
    ->name('comic.payments.fake.webhook');

Route::middleware('auth.private')->group(function () {
    Route::get('/comic/services/{offering}/checkout', [CheckoutController::class, 'show'])->name('comic.checkout.show');
    Route::post('/comic/services/{offering}/checkout', [CheckoutController::class, 'store'])
        ->middleware('throttle:10,1')
        ->name('comic.checkout.store');
    Route::post('/comic/services/vouchers', [CheckoutController::class, 'redeem'])
        ->middleware('throttle:10,1')
        ->name('comic.vouchers.redeem');

    Route::get('/comic/purchases', [PurchaseController::class, 'index'])->name('comic.purchases.index');
    Route::get('/comic/purchases/{order}', [PurchaseController::class, 'show'])->name('comic.purchases.show');
    Route::get('/comic/purchases/{order}/receipt', [PurchaseController::class, 'receipt'])->name('comic.purchases.receipt');
});

Route::middleware(['auth.private', 'comic.permission:payments.manage'])->group(function () {
    Route::get('/comic/payments/offerings', [OfferingAdminController::class, 'index'])->name('comic.payments.offerings.index');
    Route::get('/comic/payments/offerings/create', [OfferingAdminController::class, 'create'])->name('comic.payments.offerings.create');
    Route::post('/comic/payments/offerings', [OfferingAdminController::class, 'store'])->name('comic.payments.offerings.store');
    Route::get('/comic/payments/offerings/{offering}/edit', [OfferingAdminController::class, 'edit'])->name('comic.payments.offerings.edit');
    Route::put('/comic/payments/offerings/{offering}', [OfferingAdminController::class, 'update'])->name('comic.payments.offerings.update');
    Route::put('/comic/payments/currency', [OfferingAdminController::class, 'currency'])->name('comic.payments.currency');

    Route::get('/comic/payments/orders', [OrderAdminController::class, 'index'])->name('comic.payments.orders.index');
    Route::get('/comic/payments/orders/{order}', [OrderAdminController::class, 'show'])->name('comic.payments.orders.show');
    Route::post('/comic/payments/orders/{order}/confirm', [OrderAdminController::class, 'confirm'])->name('comic.payments.orders.confirm');

    Route::get('/comic/payments/grants', [GrantAdminController::class, 'index'])->name('comic.payments.grants.index');
    Route::post('/comic/payments/grants', [GrantAdminController::class, 'store'])->name('comic.payments.grants.store');
});

Route::middleware(['auth.private', 'comic.permission:payments.manage,payments.report'])->group(function () {
    Route::get('/comic/payments/revenue', [RevenueController::class, 'index'])->name('comic.payments.revenue');
});
