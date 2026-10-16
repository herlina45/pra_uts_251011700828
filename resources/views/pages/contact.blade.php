@extends('layouts.app')

@section('title', 'Kontak')

@section('content')
<!-- Header Section -->
<div class="mb-4">
    <h1 class="h3 fw-bold mb-1">Hubungi Kami</h1>
    <p class="text-muted mb-0">
        Punya pertanyaan seputar produk Butik Ceria? Silakan hubungi kami melalui informasi kontak berikut.
    </p>
</div>

<!-- Main Content Section -->
<div class="row g-4">
    <div class="col-lg-6">
        <div class="card h-100 shadow-sm border-0">
            <div class="card-body p-4">
                <h2 class="h5 fw-bold text-dark mb-4">Informasi Kontak</h2>

                <dl class="mb-0">
                    <dt class="text-muted small text-uppercase fw-bold mb-1">Alamat</dt>
                    <dd class="text-dark mb-3">Jl. Melati No. 15, Tangerang Selatan, Banten</dd>

                    <dt class="text-muted small text-uppercase fw-bold mb-1">Telepon / WhatsApp</dt>
                    <dd class="text-dark mb-3">0812-3456-7890</dd>

                    <dt class="text-muted small text-uppercase fw-bold mb-1">Email</dt>
                    <dd class="text-dark mb-3">butikceria@example.com</dd>

                    <dt class="text-muted small text-uppercase fw-bold mb-1">Jam Operasional</dt>
                    <dd class="text-dark mb-0">Senin–Sabtu, 09.00–17.00 WIB</dd>
                </dl>
            </div>
        </div>
    </div>
</div>
@endsection