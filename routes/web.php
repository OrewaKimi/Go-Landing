<?php
// routes/web.php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminProductController;
use App\Http\Controllers\Admin\AdminSalesController;
use App\Http\Controllers\Admin\AdminWithdrawalsController;
use App\Http\Controllers\Admin\AdminReviewsController;
use App\Http\Controllers\Admin\AdminAnalyticsController;
use App\Http\Controllers\Admin\AdminSettingsController;
use App\Http\Controllers\OAuthController;

// Public Routes (Pembeli)
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/product/{slug}', [HomeController::class, 'show'])->name('product.show');
Route::get('/products', [HomeController::class, 'allProducts'])->name('products');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/help', [HomeController::class, 'help'])->name('help');
Route::get('/chat', [HomeController::class, 'chat'])->name('chat');
Route::get('/search', [HomeController::class, 'search'])->name('search');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:3,1');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// OAuth Routes
Route::get('/auth/google', [OAuthController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('/auth/google/callback', [OAuthController::class, 'handleGoogleCallback'])->name('auth.google.callback');
Route::get('/auth/facebook', [OAuthController::class, 'redirectToFacebook'])->name('auth.facebook');
Route::get('/auth/facebook/callback', [OAuthController::class, 'handleFacebookCallback'])->name('auth.facebook.callback');

// Cart Routes (Pembeli - Authenticated)
Route::middleware('auth')->prefix('cart')->name('cart.')->group(function () {
    Route::get('/', [CartController::class, 'index'])->name('index');
    Route::post('/add/{product}', [CartController::class, 'add'])->name('add')->middleware('throttle:10,1');
    Route::put('/update/{cart}', [CartController::class, 'update'])->name('update');
    Route::delete('/remove/{cart}', [CartController::class, 'remove'])->name('remove');
    Route::delete('/clear', [CartController::class, 'clear'])->name('clear');
    Route::get('/checkout', [CartController::class, 'checkout'])->name('checkout');
    Route::post('/process-payment', [CartController::class, 'processPayment'])->name('process-payment')->middleware('throttle:3,1');
});

// Order Routes (Pembeli - Authenticated)
Route::middleware('auth')->prefix('orders')->name('orders.')->group(function () {
    Route::get('/', [OrderController::class, 'index'])->name('index');
    Route::get('/payment-success', [OrderController::class, 'handleSuccess'])->name('payment-success');
    Route::get('/{order}', [OrderController::class, 'show'])->name('show');
});

Route::middleware('auth')->prefix('user')->name('user.')->group(function () {
    Route::get('/profile', [UserController::class, 'profile'])->name('profile');
    Route::post('/profile', [UserController::class, 'updateProfile'])->name('profile.update')->middleware('throttle:5,1');
    Route::get('/settings', [UserController::class, 'settings'])->name('settings');
    Route::post('/settings/password', [UserController::class, 'updatePassword'])->name('settings.password')->middleware('throttle:5,1');
    Route::post('/settings/delete-account', [UserController::class, 'deleteAccount'])->name('settings.delete-account')->middleware('throttle:3,1');
});

// Admin Routes (Coming Soon)
Route::prefix('admin')->name('admin.')->group(function () {
    // Admin Auth
    Route::middleware('guest')->group(function () {
        Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AdminAuthController::class, 'login']);
    });
    
    // Admin Dashboard (Protected)
    Route::middleware(['auth', 'admin'])->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

        // Product Management
        Route::resource('products', AdminProductController::class);

        // Sales Management
        Route::prefix('sales')->name('sales.')->group(function () {
            Route::get('/', [AdminSalesController::class, 'index'])->name('index');
            Route::get('/{order}', [AdminSalesController::class, 'show'])->name('show');
            Route::post('/{order}/status', [AdminSalesController::class, 'updateStatus'])->name('update-status');
            Route::get('/export', [AdminSalesController::class, 'export'])->name('export');
        });

        // Withdrawals Management
        Route::prefix('withdrawals')->name('withdrawals.')->group(function () {
            Route::get('/', [AdminWithdrawalsController::class, 'index'])->name('index');
            Route::get('/create', [AdminWithdrawalsController::class, 'create'])->name('create');
            Route::post('/', [AdminWithdrawalsController::class, 'store'])->name('store');
            Route::get('/{id}', [AdminWithdrawalsController::class, 'show'])->name('show');
        });

        // Reviews Management
        Route::prefix('reviews')->name('reviews.')->group(function () {
            Route::get('/', [AdminReviewsController::class, 'index'])->name('index');
            Route::get('/{id}', [AdminReviewsController::class, 'show'])->name('show');
            Route::post('/{id}/approve', [AdminReviewsController::class, 'approve'])->name('approve');
            Route::post('/{id}/reject', [AdminReviewsController::class, 'reject'])->name('reject');
            Route::post('/bulk-approve', [AdminReviewsController::class, 'bulkApprove'])->name('bulk-approve');
            Route::post('/bulk-reject', [AdminReviewsController::class, 'bulkReject'])->name('bulk-reject');
        });

        // Analytics
        Route::prefix('analytics')->name('analytics.')->group(function () {
            Route::get('/', [AdminAnalyticsController::class, 'index'])->name('index');
        });

        // Settings
        Route::prefix('settings')->name('settings.')->group(function () {
            Route::get('/', [AdminSettingsController::class, 'index'])->name('index');
            Route::post('/profile', [AdminSettingsController::class, 'updateProfile'])->name('update-profile');
            Route::post('/password', [AdminSettingsController::class, 'updatePassword'])->name('update-password');
            Route::post('/store', [AdminSettingsController::class, 'updateStore'])->name('update-store');
            Route::post('/notifications', [AdminSettingsController::class, 'updateNotifications'])->name('update-notifications');
            Route::post('/payment', [AdminSettingsController::class, 'updatePayment'])->name('update-payment');
            Route::post('/delete-account', [AdminSettingsController::class, 'deleteAccount'])->name('delete-account');
        });
    });
});