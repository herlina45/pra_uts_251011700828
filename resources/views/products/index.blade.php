@extends('layouts.app')

@section('title', 'Produk')

@section('content')
<!-- Header Section -->
<div class="mb-4">
    <h1 class="h3 fw-bold mb-1">Katalog Produk</h1>
    <p class="text-muted mb-0">Handuk, selimut, dan sprei pilihan dari Butik Ceria.</p>
</div>

<!-- Filter Kategori Section -->
<div class="d-flex flex-wrap gap-2 mb-3">
    <a href="{{ route('products.index') }}"
        class="btn btn-sm {{ $selectedCategory ? 'btn-outline-primary' : 'btn-primary' }}">
        Semua
    </a>
    @foreach ($categories as $category)
    <a href="{{ route('products.index', ['kategori' => $category]) }}"
        class="btn btn-sm {{ $selectedCategory === $category ? 'btn-primary' : 'btn-outline-primary' }}">
        {{ $category }}
    </a>
    @endforeach
</div>

<!-- Informasi Jumlah Produk -->
<p class="text-muted small mb-4">
    Menampilkan {{ $products->count() }} dari {{ $products->total() }} produk
    @if ($selectedCategory)
    untuk kategori <strong>{{ $selectedCategory }}</strong>
    @endif
</p>

<!-- Product Grid Section -->
<div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 row-cols-xl-4 g-4">
    @forelse ($products as $product)
    <div class="col">
        <div class="card h-100 shadow-sm border-0">
            <a href="{{ route('products.show', $product) }}" class="ratio ratio-4x3 bg-light text-decoration-none">
                <img src="{{ asset('images/products/' . $product->image) }}"
                    class="card-img-top object-fit-cover"
                    alt="{{ $product->name }}">
            </a>

            <div class="card-body d-flex flex-column">
                <div class="mb-2">
                    <span class="badge bg-secondary fw-normal">{{ $product->category }}</span>
                    @if ($product->is_featured)
                    <span class="badge bg-warning text-dark fw-normal">Unggulan</span>
                    @endif
                </div>

                <h5 class="card-title h6 mb-1">
                    <a href="{{ route('products.show', $product) }}" class="text-decoration-none text-dark fw-bold">{{ $product->name }}</a>
                </h5>
                <p class="text-muted small mb-2">Kode: {{ $product->product_code }}</p>

                <p class="card-text small text-secondary mb-3">
                    {{ \Illuminate\Support\Str::limit($product->description, 90) }}
                </p>

                <ul class="list-unstyled small text-muted mb-3">
                    <li><strong>Ukuran:</strong> {{ $product->size }}</li>
                    <li><strong>Bahan:</strong> {{ $product->material }}</li>
                </ul>

                <div class="d-flex justify-content-between align-items-center mb-3 mt-auto">
                    <span class="fw-bold text-success">
                        Rp {{ number_format($product->price, 0, ',', '.') }}
                    </span>
                    @if ($product->stock > 0)
                    <span class="badge bg-success fw-normal">Stok: {{ $product->stock }}</span>
                    @else
                    <span class="badge bg-danger fw-normal">Habis</span>
                    @endif
                </div>

                <a href="{{ route('products.show', $product) }}"
                    class="btn btn-outline-primary btn-sm w-100">Lihat Detail</a>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="alert alert-light border text-center text-muted mb-0 py-4">Tidak ada produk yang ditemukan.</div>
    </div>
    @endforelse
</div>

<!-- Pagination Section -->
@if ($products->hasPages())
<div class="row mt-4">
    <div class="col-12 d-flex justify-content-center">
        {{ $products->links('pagination::bootstrap-5') }}
    </div>
</div>
@endif
@endsection