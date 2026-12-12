@extends('layouts.admin')

@section('title', 'Edit Produk')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Edit Produk: {{ $product->name }}</h3>
            <p class="text-muted mb-0">Perbarui detail produk atau ganti gambar produk.</p>
        </div>
        <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary">
            &larr; Kembali
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row g-3">
                    <div class="col-md-4">
                        <label for="product_code" class="form-label fw-semibold">Kode Produk <span class="text-danger">*</span></label>
                        <input
                            type="text"
                            id="product_code"
                            name="product_code"
                            value="{{ old('product_code', $product->product_code) }}"
                            class="form-control @error('product_code') is-invalid @enderror"
                            required
                        >
                        @error('product_code')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-8">
                        <label for="name" class="form-label fw-semibold">Nama Produk <span class="text-danger">*</span></label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name', $product->name) }}"
                            class="form-control @error('name') is-invalid @enderror"
                            required
                        >
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="category" class="form-label fw-semibold">Kategori <span class="text-danger">*</span></label>
                        <input
                            type="text"
                            id="category"
                            name="category"
                            value="{{ old('category', $product->category) }}"
                            class="form-control @error('category') is-invalid @enderror"
                            required
                        >
                        @error('category')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="price" class="form-label fw-semibold">Harga (Rp) <span class="text-danger">*</span></label>
                        <input
                            type="number"
                            id="price"
                            name="price"
                            value="{{ old('price', $product->price) }}"
                            min="0"
                            class="form-control @error('price') is-invalid @enderror"
                            required
                        >
                        @error('price')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="stock" class="form-label fw-semibold">Stok <span class="text-danger">*</span></label>
                        <input
                            type="number"
                            id="stock"
                            name="stock"
                            value="{{ old('stock', $product->stock) }}"
                            min="0"
                            class="form-control @error('stock') is-invalid @enderror"
                            required
                        >
                        @error('stock')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="size" class="form-label fw-semibold">Ukuran <span class="text-danger">*</span></label>
                        <input
                            type="text"
                            id="size"
                            name="size"
                            value="{{ old('size', $product->size) }}"
                            class="form-control @error('size') is-invalid @enderror"
                            required
                        >
                        @error('size')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="material" class="form-label fw-semibold">Bahan <span class="text-danger">*</span></label>
                        <input
                            type="text"
                            id="material"
                            name="material"
                            value="{{ old('material', $product->material) }}"
                            class="form-control @error('material') is-invalid @enderror"
                            required
                        >
                        @error('material')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label for="description" class="form-label fw-semibold">Deskripsi Produk <span class="text-danger">*</span></label>
                        <textarea
                            id="description"
                            name="description"
                            rows="4"
                            class="form-control @error('description') is-invalid @enderror"
                            required
                        >{{ old('description', $product->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-8">
                        <label for="image" class="form-label fw-semibold">Ganti Gambar Produk (Opsional)</label>
                        <input
                            type="file"
                            id="image"
                            name="image"
                            accept=".jpg,.jpeg,.png,.webp,image/*"
                            class="form-control @error('image') is-invalid @enderror"
                        >
                        <div class="form-text">Kosongkan jika tidak ingin mengganti gambar. Maksimal 2 MB (JPG, JPEG, PNG, WEBP).</div>
                        @error('image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        @if ($product->image)
                            <div class="mt-3">
                                <div class="small text-muted mb-1">Gambar saat ini:</div>
                                <img
                                    src="{{ asset('images/products/' . $product->image) }}"
                                    alt="{{ $product->name }}"
                                    class="img-thumbnail"
                                    style="width: 110px; height: 110px; object-fit: cover;"
                                >
                            </div>
                        @endif
                    </div>

                    <div class="col-md-4 d-flex align-items-end">
                        <div class="form-check mb-2">
                            <input
                                type="checkbox"
                                id="is_featured"
                                name="is_featured"
                                value="1"
                                class="form-check-input"
                                {{ old('is_featured', $product->is_featured) ? 'checked' : '' }}
                            >
                            <label for="is_featured" class="form-check-label fw-semibold">
                                Jadikan Produk Unggulan
                            </label>
                        </div>
                    </div>
                </div>

                <hr class="my-4">

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('admin.products.index') }}" class="btn btn-light border">Batal</a>
                    <button type="submit" class="btn btn-primary">Perbarui Produk</button>
                </div>
            </form>
        </div>
    </div>
@endsection