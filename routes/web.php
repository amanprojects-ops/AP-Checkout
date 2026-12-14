<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\GatewayController;
use App\Http\Controllers\PaymentLinkController;
use App\Http\Controllers\PayoutController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SiteSettingController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\SystemManagerController;
use App\Http\Controllers\SettlementController;
use App\Http\Controllers\CallbackController;
use App\Http\Controllers\PublicPageController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ─── Public Routes ────────────────────────────────────────────────────────

Route::get('/', [PublicPageController::class, 'home'])->name('home');
Route::get('/docs', [PublicPageController::class, 'docs'])->name('public.docs');

// ─── Auth Routes ──────────────────────────────────────────────────────────

Route::middleware('guest')->group(function () {
    Route::get('/login',    [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login',   [LoginController::class, 'login'])->name('login.post');

    Route::get('/otp/verify',  [LoginController::class, 'showOtpForm'])->name('otp.verify.form');
    Route::post('/otp/verify', [LoginController::class, 'verifyOtp'])->name('otp.verify');

    Route::get('/register',  [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register'])->name('register.post');

    Route::get('/forgot-password',  [ForgotPasswordController::class, 'showForm'])->name('forgot.form');
    Route::post('/forgot-password', [ForgotPasswordController::class, 'sendOtp'])->name('forgot.send');
    Route::post('/reset-password',  [ForgotPasswordController::class, 'reset'])->name('forgot.reset');
});

Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// ─── Public Payment Links ──────────────────────────────────────────────────
Route::get('/pay/{token}', [PaymentLinkController::class, 'show'])->name('payment.show');
Route::post('/pay/{token}', [PaymentLinkController::class, 'process'])->name('payment.process');
Route::get('/pay/success/{order}', [PaymentLinkController::class, 'success'])->name('payment.success');
// ─── Callback Routes (Webhook — no CSRF) ─────────────────────────────────

Route::prefix('callback')->withoutMiddleware([\App\Http\Middleware\VerifyCsrfToken::class])->group(function () {
    Route::post('/phonepe',    [CallbackController::class, 'phonePe'])->name('callback.phonepe');
    Route::post('/bharatpe',   [CallbackController::class, 'bharatPe'])->name('callback.bharatpe');
    Route::post('/googlepay',  [CallbackController::class, 'googlePay'])->name('callback.googlepay');
    Route::post('/paytm',      [CallbackController::class, 'paytm'])->name('callback.paytm');
    Route::post('/hdfc',       [CallbackController::class, 'hdfc'])->name('callback.hdfc');
    Route::post('/payout',     [CallbackController::class, 'payout'])->name('callback.payout');
    Route::post('/bytevip',    [CallbackController::class, 'bytevip'])->name('callback.bytevip');
});

// ─── Authenticated Routes ─────────────────────────────────────────────────

Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile
    Route::get('/profile',   [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile',   [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'changePassword'])->name('profile.password');
    Route::put('/profile/telegram', [ProfileController::class, 'bindTelegram'])->name('profile.telegram');

    // Transactions
    Route::get('/transactions',          [TransactionController::class, 'index'])->name('transactions.index');
    Route::get('/transactions/data',     [TransactionController::class, 'data'])->name('transactions.data');
    Route::get('/transactions/{id}',     [TransactionController::class, 'show'])->name('transactions.show');

    // Gateway Management
    Route::prefix('gateway')->name('gateway.')->group(function () {
        // PhonePe
        Route::get('/phonepe',              [GatewayController::class, 'phonePeForm'])->name('phonepe');
        Route::post('/phonepe/otp',         [GatewayController::class, 'phonePeSendOtp'])->name('phonepe.otp');
        Route::post('/phonepe/verify',      [GatewayController::class, 'phonePeVerify'])->name('phonepe.verify');

        // BharatPe
        Route::get('/bharatpe',             [GatewayController::class, 'bharatPeForm'])->name('bharatpe');
        Route::post('/bharatpe/otp',        [GatewayController::class, 'bharatPeSendOtp'])->name('bharatpe.otp');
        Route::post('/bharatpe/verify',     [GatewayController::class, 'bharatPeVerify'])->name('bharatpe.verify');

        // GooglePay
        Route::get('/googlepay',            [GatewayController::class, 'googlePayForm'])->name('googlepay');
        Route::post('/googlepay/otp',       [GatewayController::class, 'googlePaySendOtp'])->name('googlepay.otp');
        Route::post('/googlepay/verify',    [GatewayController::class, 'googlePayVerify'])->name('googlepay.verify');

        // Paytm
        Route::get('/paytm',                [GatewayController::class, 'paytmForm'])->name('paytm');
        Route::post('/paytm/otp',           [GatewayController::class, 'paytmSendOtp'])->name('paytm.otp');
        Route::post('/paytm/verify',        [GatewayController::class, 'paytmVerify'])->name('paytm.verify');

        // HDFC
        Route::get('/hdfc',                 [GatewayController::class, 'hdfcForm'])->name('hdfc');
        Route::post('/hdfc/otp',            [GatewayController::class, 'hdfcSendOtp'])->name('hdfc.otp');
        Route::post('/hdfc/verify',         [GatewayController::class, 'hdfcVerify'])->name('hdfc.verify');

        // SBI
        Route::get('/sbi',                  [GatewayController::class, 'sbiForm'])->name('sbi');
        Route::post('/sbi/otp',             [GatewayController::class, 'sbiSendOtp'])->name('sbi.otp');

        // Mobikwik
        Route::get('/mobikwik',             [GatewayController::class, 'mobikwikForm'])->name('mobikwik');
        Route::post('/mobikwik/otp',        [GatewayController::class, 'mobikwikSendOtp'])->name('mobikwik.otp');
        Route::post('/mobikwik/verify',     [GatewayController::class, 'mobikwikVerify'])->name('mobikwik.verify');

        // Freecharge
        Route::get('/freecharge',           [GatewayController::class, 'freechargeForm'])->name('freecharge');
        Route::post('/freecharge/otp',      [GatewayController::class, 'freechargeOtp'])->name('freecharge.otp');
        Route::post('/freecharge/verify',   [GatewayController::class, 'freechargeVerify'])->name('freecharge.verify');

        // API Details
        Route::get('/api-details',          [GatewayController::class, 'apiDetails'])->name('api-details');
    });

    // Payment Links
    Route::get('/payment-links',          [PaymentLinkController::class, 'index'])->name('links.index');
    Route::post('/payment-links',         [PaymentLinkController::class, 'create'])->name('links.create');

    // Payout
    Route::get('/payout/upi',    [PayoutController::class, 'upiForm'])->name('payout.upi.form');
    Route::post('/payout/upi',   [PayoutController::class, 'processUpi'])->name('payout.upi.process');
    Route::get('/payout/bank',   [PayoutController::class, 'bankForm'])->name('payout.bank.form');
    Route::post('/payout/bank',  [PayoutController::class, 'processBank'])->name('payout.bank.process');

    // Subscription
    Route::get('/subscription',  [SubscriptionController::class, 'index'])->name('subscription');
    Route::post('/subscription/renew', [SubscriptionController::class, 'renew'])->name('subscription.renew');

    // Settlements
    Route::get('/settlements',   [SettlementController::class, 'index'])->name('settlements.index');
    Route::post('/settlements',  [SettlementController::class, 'store'])->name('settlements.store');

    // ─── Admin Only Routes ────────────────────────────────────────────────

    Route::middleware(['admin'])->prefix('admin')->name('admin.')->group(function () {

        // User Management
        Route::get('/users',           [UserController::class, 'index'])->name('users.index');
        Route::get('/users/create',    [UserController::class, 'create'])->name('users.create');
        Route::post('/users',          [UserController::class, 'store'])->name('users.store');
        Route::get('/users/{id}/edit', [UserController::class, 'edit'])->name('users.edit');
        Route::put('/users/{id}',      [UserController::class, 'update'])->name('users.update');
        Route::delete('/users/{id}',   [UserController::class, 'destroy'])->name('users.destroy');

        // Merchant Management
        Route::get('/merchants',                   [UserController::class, 'merchants'])->name('merchants.index');
        Route::post('/merchants/{id}/connect',     [UserController::class, 'connectMerchant'])->name('merchants.connect');
        Route::post('/merchants/{id}/disconnect',  [UserController::class, 'disconnectMerchant'])->name('merchants.disconnect');

        // Site Settings
        Route::get('/settings',  [SiteSettingController::class, 'edit'])->name('settings.edit');
        Route::put('/settings',  [SiteSettingController::class, 'update'])->name('settings.update');

        // Admin Transactions (all users)
        Route::get('/transactions',      [TransactionController::class, 'adminIndex'])->name('transactions.index');
        Route::get('/transactions/data', [TransactionController::class, 'adminData'])->name('transactions.data');

        // Admin Settlements
        Route::get('/settlements',           [SettlementController::class, 'adminIndex'])->name('settlements.index');
        Route::put('/settlements/{id}',      [SettlementController::class, 'adminUpdate'])->name('settlements.update');

        // All Reports
        Route::get('/reports',           [TransactionController::class, 'reports'])->name('reports');

        // System Manager
        Route::get('/system-manager',           [SystemManagerController::class, 'index'])->name('system.manager');
        Route::put('/system-manager/seo',       [SystemManagerController::class, 'updateSeo'])->name('system.seo');
        Route::put('/system-manager/media',     [SystemManagerController::class, 'updateMedia'])->name('system.media');
        Route::put('/system-manager/smtp',      [SystemManagerController::class, 'updateSmtp'])->name('system.smtp');
        Route::put('/system-manager/telegram',  [SystemManagerController::class, 'updateTelegram'])->name('system.telegram');
    });
});
