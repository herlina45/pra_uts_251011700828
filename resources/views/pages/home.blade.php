@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
<!-- Hero Section Sederhana -->
<section class="p-4 p-md-5 mb-5 bg-body-tertiary rounded-3 text-center">
    <div class="col-lg-8 mx-auto">
        <h1 class="display-6 fw-bold mb-3">
            Selamat Datang di {{ $companyProfile->company_name ?? 'Butik Ceria' }}
        </h1>
        <p class="lead text-muted mb-4">
            {{ $companyProfile->tagline ?? 'Handuk, selimut, dan sprei yang nyaman untuk melengkapi hari-hari di rumah.' }}
        </p>
        <a href="{{ route('products.index') }}" class="btn btn-primary px-4 py-2">Lihat Semua Produk</a>
    </div>
</section>

<!-- Produk Unggulan Section -->
<section class="mb-5">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <h2 class="h4 fw-bold mb-0">Produk Unggulan</h2>
    </div>

    <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 row-cols-xl-5 g-4">
        @forelse ($featuredProducts as $product)
        <div class="col">
            <div class="card h-100 shadow-sm border-0">
                <div class="ratio ratio-4x3 bg-light">
                    <img src="{{ asset('images/products/' . $product->image) }}"
                        class="card-img-top object-fit-cover"
                        alt="{{ $product->name }}">
                </div>
                <div class="card-body d-flex flex-column">
                    <div class="mb-2">
                        <span class="badge bg-secondary fw-normal">{{ $product->category }}</span>
                    </div>
                    <h6 class="card-title mb-2">
                        <a href="{{ route('products.show', $product) }}" class="text-decoration-none text-dark stretched-link">{{ $product->name }}</a>
                    </h6>
                    <p class="fw-bold text-success mb-0 mt-auto">
                        Rp {{ number_format($product->price, 0, ',', '.') }}
                    </p>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="alert alert-light border text-center text-muted mb-0 py-4">Belum ada produk unggulan.</div>
        </div>
        @endforelse
    </div>
</section>

<!-- Artikel Terbaru (Published) Section -->
@if (isset($publishedArticles) && $publishedArticles->isNotEmpty())
<section class="mb-5">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <h2 class="h4 fw-bold mb-0">Artikel &amp; Berita</h2>
    </div>

    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
        @foreach ($publishedArticles as $article)
        <div class="col">
            <div class="card h-100 shadow-sm border-0">
                @if ($article->image)
                <div class="ratio ratio-16x9 bg-light">
                    <img src="{{ asset('images/articles/' . $article->image) }}"
                        class="card-img-top object-fit-cover"
                        alt="{{ $article->title }}">
                </div>
                @endif
                <div class="card-body d-flex flex-column">
                    <div class="text-muted small mb-2">
                        {{ $article->published_at ? $article->published_at->format('d M Y') : $article->created_at?->format('d M Y') }}
                    </div>
                    <h6 class="card-title fw-bold mb-2">{{ $article->title }}</h6>
                    <p class="text-secondary small mb-0">
                        {{ $article->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($article->content), 120) }}
                    </p>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</section>
@endif

<!-- Galeri Section -->
@if (isset($galleries) && $galleries->isNotEmpty())
<section class="mb-4">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <h2 class="h4 fw-bold mb-0">Galeri</h2>
    </div>

    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-4">
        @foreach ($galleries as $gallery)
        <div class="col">
            <div class="card h-100 shadow-sm border-0">
                <div class="ratio ratio-4x3 bg-light">
                    <img src="{{ asset('images/galleries/' . $gallery->image) }}"
                        class="card-img-top object-fit-cover"
                        alt="{{ $gallery->title }}">
                </div>
                <div class="card-body">
                    @if ($gallery->category)
                    <span class="badge bg-secondary fw-normal mb-2">{{ $gallery->category }}</span>
                    @endif
                    <h6 class="card-title fw-bold mb-1">{{ $gallery->title }}</h6>
                    @if ($gallery->caption)
                    <p class="text-muted small mb-0">{{ $gallery->caption }}</p>
                    @endif
                </div>
            </div>
        </div>
        @endforeach
    </div>
</section>
@endif
@endsection