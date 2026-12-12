<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Gallery;
use App\Models\Product;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    /**
     * Tampilkan halaman dashboard administrator.
     */
    public function index(): View
    {
        $productCount = Schema::hasTable('products') ? Product::count() : 0;
        $articleCount = Schema::hasTable('articles') ? Article::count() : 0;
        $galleryCount = Schema::hasTable('galleries') ? Gallery::count() : 0;

        return view('admin.dashboard', [
            'productCount' => $productCount,
            'articleCount' => $articleCount,
            'galleryCount' => $galleryCount,
        ]);
    }
}