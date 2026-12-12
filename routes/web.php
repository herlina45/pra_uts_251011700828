<?php

use App\Http\Controllers\PageController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminProductController;
use App\Http\Controllers\AdminArticleController;
use App\Http\Controllers\AdminGalleryController;
use App\Http\Controllers\AdminCompanyProfileController;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/tentang-kami', [PageController::class, 'about'])->name('about');
Route::get('/kontak', [PageController::class, 'contact'])->name('contact');
Route::get('/produk', [ProductController::class, 'index'])->name('products.index');
Route::get('/produk/{product}', [ProductController::class, 'show'])->name('products.show');
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

    Route::middleware('admin.auth')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        // CRUD Produk & Export PDF
        Route::get('/products/export/pdf', [AdminProductController::class, 'exportPdf'])->name('products.export.pdf');
        Route::resource('products', AdminProductController::class)->except(['show']);

        // CRUD Artikel / Berita
        Route::resource('articles', AdminArticleController::class)->except(['show']);

        // CRUD Galeri
        Route::resource('galleries', AdminGalleryController::class)->except(['show']);

        // CRUD Profil Utama Perusahaan
        Route::resource('company-profile', AdminCompanyProfileController::class)
            ->parameters(['company-profile' => 'companyProfile'])
            ->except(['show']);
    });
});