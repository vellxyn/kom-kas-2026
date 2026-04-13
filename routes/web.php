<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\isAdmin;
use App\Http\Middleware\isLogin;
use App\Http\Middleware\isStaff;
use Illuminate\Support\Facades\Route;

Route::middleware(isLogin::class)->group(function () {
    Route::get('/', function () {
        return view('login');
    })->name('login');
});

Route::post('/login-process', [AuthController::class, 'loginProcess'])->name('login-process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    
    Route::prefix('/admin')->name('admin.')->middleware(isAdmin::class)->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name("dashboard");

        Route::get('user/export-excel', [UserController::class, 'exportExcel'])->name('user.export-excel');
        Route::resource('user', UserController::class);

        Route::get('product/export-excel', [ProductController::class, 'exportExcel'])->name('product.export-excel');
        Route::put('product/{product}/update-stock', [ProductController::class, 'updateStock'])->name('product.update-stock');
        Route::resource('product', ProductController::class);

        Route::get('sale/export-excel', [SaleController::class, 'exportExcel'])->name('sale.export-excel');
        Route::resource('sale', SaleController::class);

    });

    Route::prefix('/staff')->name('staff.')->middleware(isStaff::class)->group(function () 
    {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name("dashboard");
        Route::prefix('/sale')->name('sale.')->group(function () {
            Route::get('/', [SaleController::class, 'index'])->name('index');
            Route::get('/create', [SaleController::class, 'create'])->name('create');
            Route::post('/detail', [SaleController::class, 'detail'])->name('detail');
            Route::post('/confirm-member', [SaleController::class, 'confirmMember'])->name('confirm-member');
            Route::post('/store', [SaleController::class, 'store'])->name('store');
            Route::get('/invoice', [SaleController::class, 'invoice'])->name('invoice');
            Route::get('/generate-pdf/{id}', [SaleController::class, 'generatePdf'])->name('generate-pdf');
            Route::get('sale/export-excel', [SaleController::class, 'exportExcel'])->name('export-excel');
        });
        Route::get('/product', [ProductController::class, 'index'])->name('product.index');
    });
});