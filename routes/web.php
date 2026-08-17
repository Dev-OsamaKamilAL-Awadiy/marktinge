<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\OwnerController;
use Illuminate\Support\Facades\Route;

Route::get('/lang/{locale}', [LanguageController::class, 'switch'])->name('lang.switch');

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/pharmacies', [HomeController::class, 'pharmacies'])->name('pharmacies.index');
Route::get('/pharmacies/{pharmacy}', [HomeController::class, 'pharmacy'])->name('pharmacies.show');
Route::get('/search', [HomeController::class, 'search'])->name('search');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::get('/register/owner', [AuthController::class, 'showOwnerRegister'])->name('register.owner');
    Route::post('/register/owner', [AuthController::class, 'registerOwner'])->name('register.owner.submit');
    Route::get('/register/customer', [AuthController::class, 'showCustomerRegister'])->name('register.customer');
    Route::post('/register/customer', [AuthController::class, 'registerCustomer'])->name('register.customer.submit');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'redirect'])->name('dashboard');

    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{notification}/read', [NotificationController::class, 'markRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead'])->name('notifications.read-all');

    Route::post('/orders', [CustomerController::class, 'placeOrder'])->name('orders.store');
    Route::post('/reviews', [CustomerController::class, 'storeReview'])->name('reviews.store');
    Route::post('/complaints', [CustomerController::class, 'storeComplaint'])->name('complaints.store');

    Route::prefix('admin')->middleware('role:admin')->group(function () {
        Route::get('/', [AdminController::class, 'dashboard'])->name('admin.dashboard');
        Route::get('/users', [AdminController::class, 'users'])->name('admin.users');
        Route::get('/users/create', [AdminController::class, 'createUser'])->name('admin.users.create');
        Route::post('/users', [AdminController::class, 'storeUser'])->name('admin.users.store');
        Route::get('/users/{user}/edit', [AdminController::class, 'editUser'])->name('admin.users.edit');
        Route::put('/users/{user}', [AdminController::class, 'updateUser'])->name('admin.users.update');
        Route::delete('/users/{user}', [AdminController::class, 'destroyUser'])->name('admin.users.destroy');
        Route::post('/users/{user}/approve', [AdminController::class, 'approveUser'])->name('admin.users.approve');
        Route::post('/users/{user}/reject', [AdminController::class, 'rejectUser'])->name('admin.users.reject');
        Route::get('/orders', [AdminController::class, 'orders'])->name('admin.orders');
        Route::post('/orders/{order}/status', [AdminController::class, 'updateOrderStatus'])->name('admin.orders.status');
        Route::get('/complaints', [AdminController::class, 'complaints'])->name('admin.complaints');
        Route::post('/complaints/{complaint}/resolve', [AdminController::class, 'resolveComplaint'])->name('admin.complaints.resolve');
        Route::get('/reports', [AdminController::class, 'reports'])->name('admin.reports');
    });

    Route::prefix('owner')->middleware('role:owner')->group(function () {
        Route::get('/', [OwnerController::class, 'dashboard'])->name('owner.dashboard');
        Route::get('/products', [OwnerController::class, 'products'])->name('owner.products');
        Route::get('/products/create', [OwnerController::class, 'createProduct'])->name('owner.products.create');
        Route::post('/products', [OwnerController::class, 'storeProduct'])->name('owner.products.store');
        Route::get('/products/{product}/edit', [OwnerController::class, 'editProduct'])->name('owner.products.edit');
        Route::put('/products/{product}', [OwnerController::class, 'updateProduct'])->name('owner.products.update');
        Route::delete('/products/{product}', [OwnerController::class, 'destroyProduct'])->name('owner.products.destroy');
        Route::post('/products/{product}/toggle-stock', [OwnerController::class, 'toggleStock'])->name('owner.products.toggle');
        Route::get('/analytics', [OwnerController::class, 'analytics'])->name('owner.analytics');
        Route::get('/reports', [OwnerController::class, 'reports'])->name('owner.reports');
        Route::get('/orders', [OwnerController::class, 'orders'])->name('owner.orders');
        Route::post('/orders/{order}/status', [OwnerController::class, 'updateOrderStatus'])->name('owner.orders.status');
        Route::get('/complaints', [OwnerController::class, 'complaints'])->name('owner.complaints');
    });

    Route::prefix('customer')->middleware('role:customer')->group(function () {
        Route::get('/', [CustomerController::class, 'dashboard'])->name('customer.dashboard');
        Route::get('/orders', [CustomerController::class, 'orders'])->name('customer.orders');
        Route::get('/complaints', [CustomerController::class, 'complaints'])->name('customer.complaints');
    });
});
