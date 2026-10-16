@extends('layouts.app')

@section('title', $product->name)

@section('content')
<!-- Breadcrumb Section -->
<nav aria-label="breadcrumb" class="mb-4">
    <ol class="breadcrumb bg-body-tertiary px-3 py-2 rounded-2">
        <li class="breadcrumb-item"><a href="{{ route('products.index') }}" class="text-decoration-none">Produk</a></li>
        <li class="breadcrumb-item">
            <a href="{{ route('products.index', ['kategori' => $product->category]) }}" class="text-decoration-none">{{ $product->category }}</a>
        </li>
        <li class="breadcrumb-item active text-secondary" aria-current="page">{{ $product->name }}</li>
    </ol>
</nav>

<!-- Main Product Detail Section -->
<div class="row g-4 mb-5 align-items-start">
    <!-- Gambar Produk -->
    <div class="col-md-6">
        <div class="card shadow-sm border-0 overflow-hidden">
            <img src="{{ asset('images/products/' . $product->image) }}"
                class="img-fluid w-100 object-fit-cover bg-light"
                style="height: 400px;"
                alt="{{ $product->name }}">
        </div>
    </div>

    <!-- Informasi Produk -->
    <div class="col-md-6">
        <div class="mb-2">
            <span class="badge bg-secondary fw-normal">{{ $product->category }}</span>
            @if ($product->is_featured)
            <span class="badge bg-warning text-dark fw-normal">Unggulan</span>
            @endif
        </div>

        <h1 class="h3 fw-bold mb-1">{{ $product->name }}</h1>
        <p class="text-muted small mb-3">Kode produk: {{ $product->product_code }}</p>

        <p class="fs-4 fw-bold text-success mb-3">
            Rp {{ number_format($product->price, 0, ',', '.') }}
        </p>

        <p class="text-secondary mb-4">{{ $product->description }}</p>

        <!-- Tabel Spesifikasi -->
        <table class="table table-sm border-top mb-4">
            <tbody>
                <tr>
                    <th scope="row" class="text-muted py-2" style="width: 35%">Kategori</th>
                    <td class="py-2 text-dark">{{ $product->category }}</td>
                </tr>
                <tr>
                    <th scope="row" class="text-muted py-2">Ukuran</th>
                    <td class="py-2 text-dark">{{ $product->size }}</td>
                </tr>
                <tr>
                    <th scope="row" class="text-muted py-2">Bahan</th>
                    <td class="py-2 text-dark">{{ $product->material }}</td>
                </tr>
                <tr>
                    <th scope="row" class="text-muted py-2">Stok</th>
                    <td class="py-2">
                        @if ($product->stock > 0)
                        <span class="badge bg-success fw-normal">{{ $product->stock }} tersedia</span>
                        @else
                        <span class="badge bg-danger fw-normal">Habis</span>
                        @endif
                    </td>
                </tr>
            </tbody>
        </table>

        <!-- Tombol Kembali -->
        <div>
            <a href="{{ route('products.index') }}" class="btn btn-outline-secondary btn-sm px-3 py-2">&larr; Kembali ke Katalog</a>
        </div>
    </div>
</div>

<!-- Related Products Section -->
@if ($relatedProducts->isNotEmpty())
<section class="border-top pt-4 mt-5">
    <h2 class="h5 fw-bold mb-3">Produk {{ $product->category }} Lainnya</h2>
    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-4">
        @foreach ($relatedProducts as $related)
        <div class="col">
            <div class="card h-100 shadow-sm border-0">
                <a href="{{ route('products.show', $related) }}" class="ratio ratio-4x3 bg-light text-decoration-none">
                    <img src="{{ asset('images/products/' . $related->image) }}"
                        class="card-img-top object-fit-cover"
                        alt="{{ $related->name }}">
                </a>
                <div class="card-body d-flex flex-column">
                    <h6 class="card-title h6 mb-2">
                        <a href="{{ route('products.show', $related) }}" class="text-decoration-none text-dark fw-bold">{{ $related->name }}</a>
                    </h6>
                    <p class="fw-bold text-success mb-0 mt-auto">
                        Rp {{ number_format($related->price, 0, ',', '.') }}
                    </p>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</section>
@endif
@endsection