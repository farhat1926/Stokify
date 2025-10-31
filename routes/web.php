<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\TransactionController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\SupplierController;

// ====================
// 🔐 AUTH & LOGIN
// ====================
Route::get('/', [AuthController::class, 'showLoginForm'])->name('login');
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login.form');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ====================
// 👑 ADMIN AREA
// ====================
Route::middleware(['auth', 'role:Admin'])->group(function () {
    Route::get('/admin', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('admin.dashboard');

    // Produk
    Route::resource('products', ProductController::class);

    // Transaksi
    Route::get('transactions', [TransactionController::class, 'index'])->name('transactions.index');
    Route::post('transactions', [TransactionController::class, 'store'])->name('transactions.store');
    Route::put('/transactions/{id}/status', [TransactionController::class, 'updateStatus'])->name('transactions.updateStatus');

    // Pengguna
    Route::resource('users', UserController::class);

    // Supplier
    Route::resource('suppliers', SupplierController::class);

    // Setting
    Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
    Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');
    Route::get('/profile', [SettingController::class, 'profile'])->name('profile');
    Route::put('/profile/update', [SettingController::class, 'updateProfile'])->name('profile.update');


    // Laporan
    Route::get('/reports/stock', [App\Http\Controllers\Admin\ReportController::class, 'stock'])->name('reports.stock');
    Route::get('/reports/transactions', [App\Http\Controllers\Admin\ReportController::class, 'transactions'])->name('reports.transactions');
    Route::get('/reports/user-activity', [UserController::class, 'activityReport'])->name('reports.user-activity');
});

// ====================
// 🏭 PENGELOLA GUDANG AREA
// ====================
Route::middleware(['auth', 'role:Pengelola Gudang'])
    ->prefix('gudang')
    ->name('gudang.')
    ->group(function () {

        // Dashboard Gudang
        Route::get('/', [App\Http\Controllers\managergudang\DashboardController::class, 'index'])
            ->name('dashboard');

        // Produk (ambil dari controller Admin)
        Route::get('/products', [App\Http\Controllers\managergudang\ProductGudangController::class, 'index'])
            ->name('products');


        // Transaksi
        // Transaksi (gunakan controller gudang sendiri)
        Route::get('/transactions', [App\Http\Controllers\managergudang\TransactionGudangController::class, 'index'])
            ->name('transactions');

        Route::post('/transactions', [App\Http\Controllers\managergudang\TransactionGudangController::class, 'store'])
            ->name('transactions.store');

        Route::put('/transactions/{id}/status', [App\Http\Controllers\managergudang\TransactionGudangController::class, 'updateStatus'])
            ->name('transactions.updateStatus');


        // Supplier (ambil dari controller Admin)
        Route::get('/suplier', [App\Http\Controllers\managergudang\SupplierGudangController::class, 'index'])
            ->name('suppliers');
        Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
        Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');
        Route::get('/profile', [SettingController::class, 'profile'])->name('profile');
        Route::put('/profile/update', [SettingController::class, 'updateProfile'])->name('profile.update');


        Route::get('/stock', [App\Http\Controllers\managergudang\ReportGudangController::class, 'stock'])->name('stock');
        Route::get('/transaksi', [App\Http\Controllers\managergudang\ReportGudangController::class, 'transactions'])->name('transaksi');
    });


// ====================
// 📦 SUPPLY AREA (kalau nanti mau dipakai)
// ====================
Route::middleware(['auth', 'role:Supply'])
    ->prefix('supply')
    ->name('supply.')
    ->group(function () {
        Route::get('/', [App\Http\Controllers\supply\DashboardSupplyController::class, 'index'])
            ->name('dashboard');
        Route::get('/stok', [App\Http\Controllers\supply\StockSupplyController::class, 'index'])->name('stok');
        Route::put('/stok/konfirmasi-masuk/{id}', [App\Http\Controllers\supply\StockSupplyController::class, 'konfirmasiMasuk'])->name('stok.konfirmasiMasuk');
        Route::put('/stok/konfirmasi-keluar/{id}', [App\Http\Controllers\supply\StockSupplyController::class, 'konfirmasiKeluar'])->name('stok.konfirmasiKeluar');
        Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
        Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');
        Route::get('/profile', [SettingController::class, 'profile'])->name('profile');
        Route::put('/profile/update', [SettingController::class, 'updateProfile'])->name('profile.update');
    });
