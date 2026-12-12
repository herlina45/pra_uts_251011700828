@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-2">
        <div>
            <h3 class="fw-bold mb-1">Dashboard Administrator</h3>
            <p class="text-muted mb-0">Ringkasan data dan menu pengelolaan website Butik Ceria.</p>
        </div>
        <span class="badge text-bg-secondary align-self-start align-self-md-center px-3 py-2">
            Login sebagai: {{ session('admin_email', session('admin_name', 'Administrator')) }}
        </span>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small text-uppercase fw-semibold mb-1">Total Produk</div>
                    <h2 class="fw-bold mb-2">{{ $productCount }}</h2>
                    <p class="text-muted small mb-3">Data katalog handuk, selimut, dan perlengkapan tidur.</p>
                    <a href="{{ route('admin.products.index') }}" class="btn btn-primary btn-sm">
                        Kelola Produk
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small text-uppercase fw-semibold mb-1">Total Artikel</div>
                    <h2 class="fw-bold mb-2">{{ $articleCount }}</h2>
                    <p class="text-muted small mb-3">Berita, informasi promo, dan artikel Butik Ceria.</p>
                    <a href="{{ route('admin.articles.index') }}" class="btn btn-primary btn-sm">
                        Kelola Artikel
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small text-uppercase fw-semibold mb-1">Total Galeri</div>
                    <h2 class="fw-bold mb-2">{{ $galleryCount }}</h2>
                    <p class="text-muted small mb-3">Dokumentasi koleksi dan tampilan galeri usaha.</p>
                    <a href="{{ route('admin.galleries.index') }}" class="btn btn-primary btn-sm">
                        Kelola Galeri
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-semibold">Navigasi Pengelolaan Konten</h5>
        </div>
        <div class="card-body">
            <div class="row g-2">
                <div class="col-sm-6 col-lg-3">
                    <a href="{{ route('admin.products.index') }}" class="btn btn-outline-dark w-100 py-2">
                        Manajemen Produk
                    </a>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <a href="{{ route('admin.articles.index') }}" class="btn btn-outline-dark w-100 py-2">
                        Manajemen Artikel
                    </a>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <a href="{{ route('admin.company-profile.index') }}" class="btn btn-outline-dark w-100 py-2">
                        Profil Perusahaan
                    </a>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <a href="{{ route('admin.galleries.index') }}" class="btn btn-outline-dark w-100 py-2">
                        Manajemen Galeri
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection