@extends('layouts.admin')

@section('title', 'Manajemen Produk')

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-2">
        <div>
            <h3 class="fw-bold mb-1">Manajemen Produk</h3>
            <p class="text-muted mb-0">Kelola data produk handuk, selimut, dan perlengkapan tidur Butik Ceria.</p>
        </div>

        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('admin.products.export.pdf') }}" class="btn btn-success">
                Export PDF
            </a>
            <a href="{{ route('admin.products.create') }}" class="btn btn-primary">
                + Tambah Produk
            </a>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 50px;">No</th>
                            <th style="width: 90px;">Gambar</th>
                            <th style="width: 95px;">Kode</th>
                            <th>Nama Produk</th>
                            <th>Kategori</th>
                            <th>Ukuran &amp; Bahan</th>
                            <th class="text-end">Harga</th>
                            <th class="text-center">Stok</th>
                            <th class="text-center">Unggulan</th>
                            <th class="text-center" style="width: 155px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($products as $index => $product)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    @if ($product->image)
                                        <img
                                            src="{{ asset('images/products/' . $product->image) }}"
                                            alt="{{ $product->name }}"
                                            class="img-thumbnail"
                                            style="width: 64px; height: 64px; object-fit: cover;"
                                        >
                                    @else
                                        <span class="text-muted small">Tidak ada</span>
                                    @endif
                                </td>
                                <td class="fw-semibold">{{ $product->product_code }}</td>
                                <td>
                                    <div class="fw-semibold">{{ $product->name }}</div>
                                    <div class="text-muted small text-truncate" style="max-width: 240px;">
                                        {{ $product->description }}
                                    </div>
                                </td>
                                <td>{{ $product->category }}</td>
                                <td class="small">
                                    <div>Ukuran: {{ $product->size }}</div>
                                    <div>Bahan: {{ $product->material }}</div>
                                </td>
                                <td class="text-end">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                                <td class="text-center">{{ $product->stock }}</td>
                                <td class="text-center">
                                    @if ($product->is_featured)
                                        <span class="badge text-bg-success">Ya</span>
                                    @else
                                        <span class="badge text-bg-secondary">Tidak</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-1">
                                        <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-warning btn-sm">
                                            Edit
                                        </a>
                                        <form
                                            action="{{ route('admin.products.destroy', $product) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus produk {{ addslashes($product->name) }} beserta gambarnya?');"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center text-muted py-4">
                                    Belum ada data produk.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection