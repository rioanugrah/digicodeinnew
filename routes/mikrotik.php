<?php

use Illuminate\Support\Facades\Route;

Auth::routes(
    [
        'verify' => true,
        'register' => true
    ]
);

Route::domain(env('APP_URL_SUBDOMAIN').parse_url(env('APP_URL'), PHP_URL_HOST))->group(function () {
    Route::controller(App\Http\Controllers\Mikrotik\DashboardController::class)->group(function () {
        Route::get('/', 'userIndex')->name('mikrotik.frontend.index');
        Route::get('paymentStatus', 'userPaymentStatus')->name('mikrotik.frontend.paymentStatus');
    });

    Route::controller(App\Http\Controllers\Mikrotik\VoucherController::class)->group(function () {
        Route::get('vouchers', 'index')->name('mikrotik.vouchers.index');
        Route::post('vouchers', 'store')->name('mikrotik.vouchers.store');
        Route::post('vouchers/{voucher}/sync', 'sync')->name('mikrotik.vouchers.sync');
        Route::delete('vouchers/{voucher}', 'destroy')->name('mikrotik.vouchers.destroy');
    });
    
    Route::controller(App\Http\Controllers\Mikrotik\VoucherProfileController::class)->group(function () {
        Route::get('profiles', 'index')->name('mikrotik.profiles.index');
        Route::post('profiles', 'store')->name('mikrotik.profiles.store');
        Route::delete('profiles/{profile}', 'destroy')->name('mikrotik.profiles.destroy');
    });

    Route::prefix('payments')->name('mikrotik.payment.')->group(function () {
        // Daftar metode pembayaran
        Route::get('/channels', [App\Http\Controllers\Mikrotik\PaymentController::class, 'channels'])
            ->name('channels');

        // Membuat transaksi
        Route::post('/checkout', [App\Http\Controllers\Mikrotik\PaymentController::class, 'store'])
            ->name('store');

        // Cek status pembayaran
        Route::get('/status/{invoiceNumber}', [App\Http\Controllers\Mikrotik\PaymentController::class, 'status'])
            ->middleware('auth')
            ->name('status');

        // Redirect setelah pembayaran
        Route::get('/return', [App\Http\Controllers\Mikrotik\PaymentController::class, 'paymentReturn'])
            ->name('return');
    });

    Route::get('mikrotik', [App\Http\Controllers\Mikrotik\MikrotikController::class,'index'])->name('mikrotik.index');

});

Route::get('test', function(){
    // return parse_url(env('APP_URL'), PHP_URL_HOST);
    switch ('voucher.'.parse_url(env('APP_URL'), PHP_URL_HOST)) {
        case 'voucher.'.parse_url(env('APP_URL'), PHP_URL_HOST):
            return 'OK';
            break;
        
        default:
            # code...
            break;
    }
});