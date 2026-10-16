@extends('layouts.app')

@section('title', $product->name)

@section('content')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('products.index') }}">Produk</a></li>
            <li class="breadcrumb-item">
                <a href="{{ route('products.index', ['kategori' => $product->category]) }}">{{ $product->category }}</a>
            </li>
            <li class="breadcrumb-item active" aria-current="page">{{ $product->name }}</li>
        </ol>
    </nav>

    <div class="row g-4 mb-5">
        <div class="col-md-6">
            <img src="{{ asset('images/products/' . $product->image) }}"
                 class="img-fluid rounded shadow-sm w-100"
                 alt="{{ $product->name }}">
        </div>

        <div class="col-md-6">
            <div class="mb-2">
                <span class="badge text-bg-secondary">{{ $product->category }}</span>
                @if ($product->is_featured)
                    <span class="badge text-bg-warning">Unggulan</span>
                @endif
            </div>

            <h1 class="h2">{{ $product->name }}</h1>
            <p class="text-muted">Kode produk: {{ $product->product_code }}</p>

            <p class="fs-3 fw-bold text-primary">
                Rp {{ number_format($product->price, 0, ',', '.') }}
            </p>

            <p>{{ $product->description }}</p>

            <table class="table table-sm">
                <tbody>
                    <tr>
                        <th scope="row" style="width: 35%">Kategori</th>
                        <td>{{ $product->category }}</td>
                    </tr>
                    <tr>
                        <th scope="row">Ukuran</th>
                        <td>{{ $product->size }}</td>
                    </tr>
                    <tr>
                        <th scope="row">Bahan</th>
                        <td>{{ $product->material }}</td>
                    </tr>
                    <tr>
                        <th scope="row">Stok</th>
                        <td>
                            @if ($product->stock > 0)
                                <span class="badge text-bg-success">{{ $product->stock }} tersedia</span>
                            @else
                                <span class="badge text-bg-danger">Habis</span>
                            @endif
                        </td>
                    </tr>
                </tbody>
            </table>

            <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">&larr; Kembali ke Katalog</a>
        </div>
    </div>

    @if ($relatedProducts->isNotEmpty())
        <section>
            <h2 class="h4 mb-3">Produk {{ $product->category }} Lainnya</h2>
            <div class="row row-cols-1 row-cols-sm-3 g-4">
                @foreach ($relatedProducts as $related)
                    <div class="col">
                        <div class="card h-100 shadow-sm">
                            <a href="{{ route('products.show', $related) }}" class="ratio ratio-4x3">
                                <img src="{{ asset('images/products/' . $related->image) }}"
                                     class="card-img-top object-fit-cover"
                                     alt="{{ $related->name }}">
                            </a>
                            <div class="card-body">
                                <h6 class="card-title mb-1">{{ $related->name }}</h6>
                                <p class="fw-bold text-primary mb-0">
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