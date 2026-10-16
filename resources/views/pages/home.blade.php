@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
<!-- Hero Section Sederhana -->
<section class="p-4 p-md-5 mb-5 bg-body-tertiary rounded-3 text-center">
    <div class="col-lg-8 mx-auto">
        <h1 class="display-6 fw-bold mb-3">Selamat Datang di Butik Ceria</h1>
        <p class="lead text-muted mb-4">
            Handuk, selimut, dan sprei yang nyaman untuk melengkapi hari-hari di rumah.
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
@endsection