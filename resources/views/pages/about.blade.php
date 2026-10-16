@extends('layouts.app')

@section('title', 'Tentang Kami')

@section('content')
<!-- Header Section -->
<div class="mb-4">
    <h1 class="h3 fw-bold mb-1">Tentang Kami</h1>
    <p class="text-muted mb-0">Mengenal lebih dekat profil dan komitmen dari Butik Ceria.</p>
</div>

<!-- Main Content Section -->
<div class="row g-4 align-items-start">
    <!-- Kolom Deskripsi, Visi, & Misi -->
    <div class="col-lg-8">
        <div class="card shadow-sm border-0 p-4 mb-4 mb-lg-0">
            <p class="lead fs-6 text-secondary mb-4">
                Butik Ceria adalah usaha yang menyediakan perlengkapan rumah tangga berupa handuk, selimut, dan sprei.
            </p>

            <h2 class="h5 fw-bold text-dark mt-3">Visi</h2>
            <p class="text-secondary mb-4">
                Menjadi usaha perlengkapan rumah tangga yang terpercaya dengan menyediakan produk berkualitas, nyaman digunakan, dan sesuai dengan kebutuhan pelanggan.
            </p>

            <h2 class="h5 fw-bold text-dark mt-3">Misi</h2>
            <ul class="text-secondary mb-0 ps-3">
                <li class="mb-2">Menyediakan handuk, selimut, dan sprei dengan kualitas yang baik dan pilihan yang beragam.</li>
                <li class="mb-2">Memberikan pelayanan yang ramah serta membantu pelanggan menemukan produk yang sesuai dengan kebutuhannya.</li>
                <li>Menawarkan produk dengan harga yang wajar dan mampu bersaing.</li>
            </ul>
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
@endsection