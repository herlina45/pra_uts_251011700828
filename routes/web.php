<?php

use App\Http\Controllers\PageController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminDashboardController;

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

        // Placeholder menu pengelolaan (akan diimplementasikan pada tahap berikutnya)
        Route::get('/products', function () {
            return redirect()->route('admin.dashboard')->with('error', 'Menu Manajemen Produk akan diimplementasikan pada tahap berikutnya.');
        })->name('products.index');

        Route::get('/articles', function () {
            return redirect()->route('admin.dashboard')->with('error', 'Menu Manajemen Artikel akan diimplementasikan pada tahap berikutnya.');
        })->name('articles.index');

        Route::get('/company-profile', function () {
            return redirect()->route('admin.dashboard')->with('error', 'Menu Profil Perusahaan akan diimplementasikan pada tahap berikutnya.');
        })->name('company-profile.index');

        Route::get('/galleries', function () {
            return redirect()->route('admin.dashboard')->with('error', 'Menu Manajemen Galeri akan diimplementasikan pada tahap berikutnya.');
        })->name('galleries.index');
    });
});
