<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\TagController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\ReferralController;
use App\Http\Controllers\RegistrationController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/admin');
});

Route::get('/r/{ref_code}', [ReferralController::class, 'show'])->name('referral.show');
Route::post('/register-service', [RegistrationController::class, 'store'])->name('register-service');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('login', [AuthController::class, 'showLoginForm'])->name('login');
        Route::post('login', [AuthController::class, 'login'])->name('login.submit');
    });

    Route::middleware('auth')->group(function () {
        Route::post('logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::post('/telegram/unlink', [DashboardController::class, 'unlinkTelegram'])->name('telegram.unlink');

        Route::resource('users', UserController::class)->except(['show']);
        Route::resource('customers', CustomerController::class)->except(['create', 'store', 'show']);
        Route::resource('tags', TagController::class)->except(['show']);
        Route::resource('services', ServiceController::class)->except(['show']);
    });
});

// Telegram Webhook
Route::post('/telegram-webhook', function (\SergiX44\Nutgram\Nutgram $bot) {
    defer(function () use ($bot) {
        $bot->run();
    });

    return response()->json(['status' => 'ok']);
});
