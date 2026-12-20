<?php

use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\Driver\AccountController;
use App\Http\Controllers\Driver\DashboardController;
use App\Http\Controllers\Driver\PasswordController;
use App\Http\Controllers\Driver\ProfileController;
use App\Http\Controllers\Driver\SubscriptionController;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\DriverController as AdminDriverController;
use App\Http\Controllers\Admin\ContactSubmissionController;
use App\Http\Controllers\Admin\DocumentController;
use App\Http\Controllers\Admin\PlanController;
use App\Http\Controllers\Admin\SubscriptionController as AdminSubscriptionController;
use App\Http\Controllers\Admin\PasswordController as AdminPasswordController;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\TwoFactorController as AdminTwoFactorController;
use App\Http\Controllers\Auth\TwoFactorChallengeController;
use App\Http\Controllers\Driver\TwoFactorController;
use Illuminate\Support\Facades\Route;

// Public pages
Route::get('/', function () {
    return view('pages.home');
});

Route::get('/about', function () {
    return view('pages.about');
});

Route::get('/pricing', function () {
    $plans = \App\Models\Plan::where('is_active', true)->orderBy('price')->get();
    return view('pages.pricing', compact('plans'));
});

Route::get('/contact', function () {
    return view('pages.contact');
});

Route::get('/terms', function () {
    return view('pages.terms');
});

Route::get('/privacy', function () {
    return view('pages.privacy');
});

Route::get('/faqs', function () {
    $faqs = \App\Models\Faq::active()->get();
    return view('pages.faqs', compact('faqs'));
});

Route::post('/contact', [ContactController::class, 'store'])->middleware('throttle:forms');

// Guest-only auth routes
Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register'])->middleware('throttle:forms');
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->middleware('throttle:login');
    Route::get('/forgot-password', [ForgotPasswordController::class, 'showForgotForm'])->name('password.request');
    Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLink'])->middleware('throttle:forms')->name('password.email');
    Route::get('/reset-password/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [ResetPasswordController::class, 'reset'])->name('password.update');
});

// 2FA challenge (user not fully logged in yet)
Route::get('/two-factor-challenge', [TwoFactorChallengeController::class, 'show'])->name('two-factor.challenge');
Route::post('/two-factor-challenge', [TwoFactorChallengeController::class, 'verify'])->middleware('throttle:two-factor')->name('two-factor.challenge.verify');

// Stripe callbacks (user not logged in yet)
Route::get('/register/success', [RegisterController::class, 'handleStripeSuccess'])->name('register.success');
Route::get('/register/cancel', [RegisterController::class, 'handleStripeCancel'])->name('register.cancel');

// Stripe webhook (no CSRF)
Route::post('/stripe/webhook', [RegisterController::class, 'handleWebhook'])
    ->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class]);

// Authenticated driver routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/documents', [ProfileController::class, 'updateDocuments'])->name('profile.documents');
    Route::get('/profile/documents/{document}', [ProfileController::class, 'document'])->name('profile.document');

    // Password
    Route::get('/password', [PasswordController::class, 'show'])->name('password.change');
    Route::put('/password', [PasswordController::class, 'update'])->name('password.change.update');

    // Subscription
    Route::get('/subscription', [SubscriptionController::class, 'index'])->name('subscription');
    Route::put('/subscription/{subscription}/cancel', [SubscriptionController::class, 'cancel'])->name('subscription.cancel');
    Route::post('/subscription/buy', [SubscriptionController::class, 'buy'])->name('subscription.buy');
    Route::get('/subscription/buy/success', [SubscriptionController::class, 'buySuccess'])->name('subscription.buy.success');
    Route::get('/subscription/{subscription}/invoice', [SubscriptionController::class, 'invoice'])->name('subscription.invoice');

    // Two-Factor Authentication
    Route::get('/two-factor', [TwoFactorController::class, 'show'])->name('two-factor.show');
    Route::post('/two-factor/enable', [TwoFactorController::class, 'enable'])->name('two-factor.enable');
    Route::get('/two-factor/setup', [TwoFactorController::class, 'setup'])->name('two-factor.setup');
    Route::post('/two-factor/confirm', [TwoFactorController::class, 'confirm'])->name('two-factor.confirm');
    Route::delete('/two-factor', [TwoFactorController::class, 'disable'])->name('two-factor.disable');

    // Account deletion
    Route::delete('/account', [AccountController::class, 'destroy'])->name('account.destroy');
});

// Admin routes
Route::redirect('/admin', '/admin/dashboard');
Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/login', [AdminAuthController::class, 'showLoginForm'])->name('login');
        Route::post('/login', [AdminAuthController::class, 'login'])->middleware('throttle:login');
    });

    Route::middleware(['auth', 'admin'])->group(function () {
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::get('/drivers', [AdminDriverController::class, 'index'])->name('drivers.index');
        Route::get('/drivers/{user}', [AdminDriverController::class, 'show'])->name('drivers.show');
        Route::post('/drivers/{user}/approve', [AdminDriverController::class, 'approve'])->name('drivers.approve');
        Route::post('/drivers/{user}/reject', [AdminDriverController::class, 'reject'])->name('drivers.reject');
        Route::get('/documents/{user}/{document}', [AdminDriverController::class, 'viewDocument'])->name('drivers.document');
        Route::get('/contacts', [ContactSubmissionController::class, 'index'])->name('contacts.index');
        Route::get('/contacts/{submission}', [ContactSubmissionController::class, 'show'])->name('contacts.show');
        Route::delete('/contacts/{submission}', [ContactSubmissionController::class, 'destroy'])->name('contacts.destroy');
        Route::get('/plans', [PlanController::class, 'index'])->name('plans.index');
        Route::get('/plans/create', [PlanController::class, 'create'])->name('plans.create');
        Route::post('/plans', [PlanController::class, 'store'])->name('plans.store');
        Route::get('/plans/{plan}/edit', [PlanController::class, 'edit'])->name('plans.edit');
        Route::put('/plans/{plan}', [PlanController::class, 'update'])->name('plans.update');
        Route::delete('/plans/{plan}', [PlanController::class, 'destroy'])->name('plans.destroy');

        // Subscriptions
        Route::get('/subscriptions', [AdminSubscriptionController::class, 'index'])->name('subscriptions.index');

        // Driver document verification & export
        Route::post('/drivers/{user}/verify-documents', [AdminDriverController::class, 'verifyDocuments'])->name('drivers.verify');
        Route::post('/drivers/{user}/unverify-documents', [AdminDriverController::class, 'unverifyDocuments'])->name('drivers.unverify');
        Route::get('/drivers-export', [AdminDriverController::class, 'export'])->name('drivers.export');

        // Documents
        Route::get('/documents', [DocumentController::class, 'index'])->name('documents.index');
        Route::get('/documents/export', [DocumentController::class, 'exportZip'])->name('documents.export');

        // Admin Password
        Route::get('/password', [AdminPasswordController::class, 'show'])->name('password.show');
        Route::put('/password', [AdminPasswordController::class, 'update'])->name('password.update');

        // Admin Two-Factor Authentication
        Route::get('/two-factor', [AdminTwoFactorController::class, 'show'])->name('two-factor.show');
        Route::post('/two-factor/enable', [AdminTwoFactorController::class, 'enable'])->name('two-factor.enable');
        Route::get('/two-factor/setup', [AdminTwoFactorController::class, 'setup'])->name('two-factor.setup');
        Route::post('/two-factor/confirm', [AdminTwoFactorController::class, 'confirm'])->name('two-factor.confirm');
        Route::delete('/two-factor', [AdminTwoFactorController::class, 'disable'])->name('two-factor.disable');

        // Site Content Settings
        Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
        Route::put('/settings', [SettingsController::class, 'update'])->name('settings.update');

        // FAQs
        Route::get('/faqs', [FaqController::class, 'index'])->name('faqs.index');
        Route::post('/faqs', [FaqController::class, 'store'])->name('faqs.store');
        Route::put('/faqs/{faq}', [FaqController::class, 'update'])->name('faqs.update');
        Route::post('/faqs/{faq}/move', [FaqController::class, 'move'])->name('faqs.move');
        Route::delete('/faqs/{faq}', [FaqController::class, 'destroy'])->name('faqs.destroy');
    });
});
