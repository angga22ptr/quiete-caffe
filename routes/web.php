
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StockMovementController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SalesController;
use App\Http\Controllers\StoreSettingsController;
use App\Http\Controllers\ProfileController;

/*
|--------------------------------------------------------------------------
| QUIETE CAFFE - POINT OF SALE & MANAGEMENT SYSTEM
|--------------------------------------------------------------------------
*/

/*
|--------------------------------------------------------------------------
| 1. HALAMAN LOGIN (GUEST)
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    Route::get('/', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('login.process');

});

/*
|--------------------------------------------------------------------------
| 2. HALAMAN YANG MEMBUTUHKAN LOGIN
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Pengalihan Dashboard Berdasarkan Role
    |--------------------------------------------------------------------------
    */

    Route::get('/dashboard', function () {

        if (auth()->user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('kasir.dashboard');

    })->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | Logout
    |--------------------------------------------------------------------------
    */

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    /*
    |--------------------------------------------------------------------------
    | 3. HALAMAN ADMIN
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:admin')
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {

            /*
            |--------------------------------------------------------------------------
            | Dashboard Admin
            |--------------------------------------------------------------------------
            */

            Route::get('/dashboard', [SalesController::class, 'dashboard'])->name('dashboard');

            /*
            |--------------------------------------------------------------------------
            | Kategori Menu
            |--------------------------------------------------------------------------
            */

            Route::resource(
                'categories',
                CategoryController::class
            )->except(['show']);

            /*
            |--------------------------------------------------------------------------
            | Data Produk
            |--------------------------------------------------------------------------
            */

            Route::resource(
                'products',
                ProductController::class
            )->except(['show']);

            /*
            |--------------------------------------------------------------------------
            | Manajemen Stok
            |--------------------------------------------------------------------------
            */

            Route::prefix('stocks')
                ->name('stocks.')
                ->controller(StockMovementController::class)
                ->group(function () {

                    Route::get('/', 'index')
                        ->name('index');

                    Route::get('/create', 'create')
                        ->name('create');

                    Route::post('/', 'store')
                        ->name('store');

                    Route::get('/history', 'history')
                        ->name('history');

                });

            /*
            |--------------------------------------------------------------------------
            | Kelola Pengguna
            |--------------------------------------------------------------------------
            */

            Route::resource(
                'users',
                UserController::class
            )->except(['show']);

Route::get('transactions', [SalesController::class,'index'])->name('transactions.index');
Route::get('transactions/{transaction}', [SalesController::class,'show'])->name('transactions.show');
Route::get('reports', [SalesController::class,'index'])->name('reports.index');
Route::get('reports/export', [SalesController::class,'export'])->name('reports.export');
Route::get('settings', [StoreSettingsController::class,'edit'])->name('settings.edit');
Route::put('settings', [StoreSettingsController::class,'update'])->name('settings.update');
Route::get('profile',[ProfileController::class,'edit'])->name('profile.edit');
Route::put('profile',[ProfileController::class,'update'])->name('profile.update');
            /*
            |--------------------------------------------------------------------------
            | Data Transaksi
            |--------------------------------------------------------------------------
            | Tahap pengembangan selanjutnya.
            |--------------------------------------------------------------------------
            */

            /*
            |--------------------------------------------------------------------------
            | Laporan Penjualan
            |--------------------------------------------------------------------------
            | Tahap pengembangan selanjutnya.
            |--------------------------------------------------------------------------
            */

            /*
            |--------------------------------------------------------------------------
            | Profil dan Pengaturan Sistem
            |--------------------------------------------------------------------------
            | Tahap pengembangan selanjutnya.
            |--------------------------------------------------------------------------
            */

        });

    /*
    |--------------------------------------------------------------------------
    | 4. HALAMAN KASIR
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:kasir')
        ->prefix('kasir')
        ->name('kasir.')
        ->group(function () {

            /*
            |--------------------------------------------------------------------------
            | Dashboard Kasir
            |--------------------------------------------------------------------------
            */

            Route::get('/dashboard', [SalesController::class, 'dashboard'])->name('dashboard');

Route::get('pos', [SalesController::class,'pos'])->name('pos.index');
Route::post('pos', [SalesController::class,'store'])->name('pos.store');
Route::get('transactions', [SalesController::class,'index'])->name('transactions.index');
Route::get('transactions/{transaction}', [SalesController::class,'show'])->name('transactions.show');
Route::get('profile',[ProfileController::class,'edit'])->name('profile.edit');
Route::put('profile',[ProfileController::class,'update'])->name('profile.update');
            /*
            |--------------------------------------------------------------------------
            | Point of Sale (POS)
            |--------------------------------------------------------------------------
            | Tahap pengembangan selanjutnya.
            |--------------------------------------------------------------------------
            */

            /*
            |--------------------------------------------------------------------------
            | Riwayat Transaksi Kasir
            |--------------------------------------------------------------------------
            | Tahap pengembangan selanjutnya.
            |--------------------------------------------------------------------------
            */

            /*
            |--------------------------------------------------------------------------
            | Profil Kasir
            |--------------------------------------------------------------------------
            | Tahap pengembangan selanjutnya.
            |--------------------------------------------------------------------------
            */

        });

});
