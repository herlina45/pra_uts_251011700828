@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
<section class="p-5 mb-5 bg-body-tertiary rounded-3 text-center">
    <h1 class="display-5 fw-bold">Selamat Datang di Butik Ceria</h1>
    <p class="lead mb-4">
        Handuk, selimut, dan sprei yang nyaman untuk melengkapi hari-hari di rumah.
    </p>
    <a href="{{ route('products.index') }}" class="btn btn-primary btn-lg">Lihat Semua Produk</a>
</section>

<section>
    <h2 class="mb-4">Produk Unggulan</h2>

    <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 row-cols-xl-5 g-4">
        @forelse ($featuredProducts as $product)
        <div class="col">
            <div class="card h-100 shadow-sm">
                <div class="ratio ratio-4x3">
                    <img src="{{ asset('images/products/' . $product->image) }}"
                        class="card-img-top object-fit-cover"
                        alt="{{ $product->name }}">
                </div>
                <div class="card-body">
                    <span class="badge text-bg-secondary mb-2">{{ $product->category }}</span>
                    <h6 class="card-title mb-1">
                        <a href="{{ route('products.show', $product) }}" class="text-decoration-none">{{ $product->name }}</a>
                    </h6>
                    <p class="fw-bold text-primary mb-0">
                        Rp {{ number_format($product->price, 0, ',', '.') }}
                    </p>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="alert alert-info mb-0">Belum ada produk unggulan.</div>
        </div>
        @endforelse
    </div>
</section>
@endsection