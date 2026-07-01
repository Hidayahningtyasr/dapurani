<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Customer\OrderController;
use App\Http\Controllers\Frontend\OrderController as FrontendOrderController;

Route::middleware('auth:customer')->group(function () {
    // Orders
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{orderNumber}', [OrderController::class, 'show'])->name('orders.show');
    Route::post('/orders', [FrontendOrderController::class, 'store'])->name('orders.store');
    
    // Order Actions
    Route::post('/orders/{orderNumber}/upload-payment', [OrderController::class, 'uploadPayment'])->name('orders.upload-payment');
    Route::post('/orders/{orderNumber}/confirm-receipt', [OrderController::class, 'confirmReceipt'])->name('orders.confirm-receipt');
    Route::get('/orders/{orderNumber}/confirm-payment', [FrontendOrderController::class, 'confirmPayment'])->name('orders.confirm-payment');
    
    // Order Cancellation
    Route::get('/orders/{orderNumber}/cancel', [OrderController::class, 'showCancelForm'])->name('orders.cancel.form');
    Route::put('/orders/{orderNumber}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');
    
    // Refund Status
    Route::get('/orders/{orderNumber}/refund', [OrderController::class, 'showRefundStatus'])->name('orders.refund');
});
