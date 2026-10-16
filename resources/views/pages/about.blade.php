@extends('layouts.app')

@section('title', 'Tentang Kami')

@section('content')
    <h1 class="mb-4">Tentang Kami</h1>

    <div class="row g-4">
        <div class="col-lg-8">
            <p>
                Butik Ceria adalah usaha yang menyediakan perlengkapan rumah tangga
                berupa handuk, selimut, dan sprei. <!-- GANTI: ceritakan sejarah / profil singkat tempat kerja lo -->
            </p>

            <h2 class="h4 mt-4">Visi</h2>
            <p><!-- GANTI: isi visi --></p>

            <h2 class="h4 mt-4">Misi</h2>
            <ul>
                <li><!-- GANTI: misi 1 --></li>
                <li><!-- GANTI: misi 2 --></li>
                <li><!-- GANTI: misi 3 --></li>
            </ul>
        </div>

        <div class="col-lg-4">
            <div class="card">
                <div class="card-body">
                    <h2 class="h5">Produk Kami</h2>
                    <ul class="mb-0">
                        <li>Handuk</li>
                        <li>Selimut</li>
                        <li>Sprei</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection