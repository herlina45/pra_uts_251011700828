@extends('layouts.app')

@section('title', 'Tentang Kami')

@section('content')
<!-- Header Section -->
<div class="mb-4">
    <h1 class="h3 fw-bold mb-1">Tentang Kami</h1>
    <p class="text-muted mb-0">
        Mengenal lebih dekat profil dan komitmen dari {{ $companyProfile->company_name ?? 'Butik Ceria' }}.
    </p>
</div>

<!-- Main Content Section -->
<div class="row g-4 align-items-start">
    <!-- Kolom Deskripsi, Visi, & Misi -->
    <div class="col-lg-8">
        <div class="card shadow-sm border-0 p-4 mb-4 mb-lg-0">
            <p class="lead fs-6 text-secondary mb-4">
                {{ $companyProfile->about ?? 'Butik Ceria adalah usaha yang menyediakan perlengkapan rumah tangga berupa handuk, selimut, dan sprei.' }}
            </p>

            <h2 class="h5 fw-bold text-dark mt-3">Visi</h2>
            <p class="text-secondary mb-4">
                {{ $companyProfile->vision ?? 'Menjadi usaha perlengkapan rumah tangga yang terpercaya dengan menyediakan produk berkualitas, nyaman digunakan, dan sesuai dengan kebutuhan pelanggan.' }}
            </p>

            <h2 class="h5 fw-bold text-dark mt-3">Misi</h2>
            @if (!empty($companyProfile?->mission))
                <div class="text-secondary mb-0">
                    {!! nl2br(e($companyProfile->mission)) !!}
                </div>
            @else
                <ul class="text-secondary mb-0 ps-3">
                    <li class="mb-2">Menyediakan handuk, selimut, dan sprei dengan kualitas yang baik dan pilihan yang beragam.</li>
                    <li class="mb-2">Memberikan pelayanan yang ramah serta membantu pelanggan menemukan produk yang sesuai dengan kebutuhannya.</li>
                    <li>Menawarkan produk dengan harga yang wajar dan mampu bersaing.</li>
                </ul>
            @endif
        </div>
    </div>

    <!-- Kolom Informasi Ringkas / Card Produk Kami -->
    <div class="col-lg-4">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <h2 class="h5 fw-bold text-dark mb-3">Produk Kami</h2>
                <ul class="list-unstyled text-secondary mb-0">
                    <li class="py-2 border-bottom d-flex align-items-center">
                        <span class="text-success me-2">&bull;</span> Handuk
                    </li>
                    <li class="py-2 border-bottom d-flex align-items-center">
                        <span class="text-success me-2">&bull;</span> Selimut
                    </li>
                    <li class="py-2 d-flex align-items-center">
                        <span class="text-success me-2">&bull;</span> Sprei
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

@if (isset($galleries) && $galleries->isNotEmpty())
<section class="mt-5">
    <h2 class="h4 fw-bold mb-4">Galeri {{ $companyProfile->company_name ?? 'Butik Ceria' }}</h2>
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