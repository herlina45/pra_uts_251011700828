@extends('layouts.app')

@section('title', 'Produk')

@section('content')
    <div class="mb-4">
        <h1 class="mb-1">Katalog Produk</h1>
        <p class="text-muted mb-0">Handuk, selimut, dan sprei pilihan dari Butik Ceria.</p>
    </div>

    {{-- Filter kategori --}}
    <div class="d-flex flex-wrap gap-2 mb-4">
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

    <p class="text-muted small">
        Menampilkan {{ $products->count() }} produk
        @if ($selectedCategory)
            untuk kategori <strong>{{ $selectedCategory }}</strong>
        @endif
    </p>

    <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 row-cols-xl-4 g-4">
        @forelse ($products as $product)
            <div class="col">
                <div class="card h-100 shadow-sm">
                    <a href="{{ route('products.show', $product) }}" class="ratio ratio-4x3">
                        <img src="{{ asset('images/products/' . $product->image) }}"
                             class="card-img-top object-fit-cover"
                             alt="{{ $product->name }}">
                    </a>

                    <div class="card-body d-flex flex-column">
                        <div class="mb-2">
                            <span class="badge text-bg-secondary">{{ $product->category }}</span>
                            @if ($product->is_featured)
                                <span class="badge text-bg-warning">Unggulan</span>
                            @endif
                        </div>

                        <h5 class="card-title mb-1">{{ $product->name }}</h5>
                        <p class="text-muted small mb-2">Kode: {{ $product->product_code }}</p>

                        <p class="card-text small">
                            {{ \Illuminate\Support\Str::limit($product->description, 90) }}
                        </p>

                        <ul class="list-unstyled small mb-3">
                            <li><strong>Ukuran:</strong> {{ $product->size }}</li>
                            <li><strong>Bahan:</strong> {{ $product->material }}</li>
                        </ul>

                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="fw-bold text-primary">
                                Rp {{ number_format($product->price, 0, ',', '.') }}
                            </span>
                            @if ($product->stock > 0)
                                <span class="badge text-bg-success">Stok: {{ $product->stock }}</span>
                            @else
                                <span class="badge text-bg-danger">Habis</span>
                            @endif
                        </div>

                        <a href="{{ route('products.show', $product) }}"
                           class="btn btn-outline-primary btn-sm mt-auto">Lihat Detail</a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info mb-0">Tidak ada produk yang ditemukan.</div>
            </div>
        @endforelse
    </div>
@endsection