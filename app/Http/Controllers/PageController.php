<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\CompanyProfile;
use App\Models\Gallery;
use App\Models\Product;
use Illuminate\Support\Facades\Schema;

class PageController extends Controller
{
    public function home()
    {
        $featuredProducts = Product::where('is_featured', true)->get();

        $companyProfile = Schema::hasTable('company_profiles')
            ? CompanyProfile::orderBy('id')->first()
            : null;

        $publishedArticles = Schema::hasTable('articles')
            ? Article::where('status', 'published')
                ->orderByDesc('published_at')
                ->orderByDesc('id')
                ->take(6)
                ->get()
            : collect();

        $galleries = Schema::hasTable('galleries')
            ? Gallery::orderByDesc('id')
                ->take(6)
                ->get()
            : collect();

        return view('pages.home', compact(
            'featuredProducts',
            'companyProfile',
            'publishedArticles',
            'galleries'
        ));
    }

    public function about()
    {
        $companyProfile = Schema::hasTable('company_profiles')
            ? CompanyProfile::orderBy('id')->first()
            : null;

        $galleries = Schema::hasTable('galleries')
            ? Gallery::orderByDesc('id')->get()
            : collect();

        return view('pages.about', compact('companyProfile', 'galleries'));
    }

    public function contact()
    {
        $companyProfile = Schema::hasTable('company_profiles')
            ? CompanyProfile::orderBy('id')->first()
            : null;

        return view('pages.contact', compact('companyProfile'));
    }
}