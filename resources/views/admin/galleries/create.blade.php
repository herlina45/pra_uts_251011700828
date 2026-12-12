@extends('layouts.admin')

@section('title', 'Tambah Galeri')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Tambah Item Galeri</h3>
            <p class="text-muted mb-0">Unggah foto baru untuk galeri Butik Ceria.</p>
        </div>
        <a href="{{ route('admin.galleries.index') }}" class="btn btn-outline-secondary">
            &larr; Kembali
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <form action="{{ route('admin.galleries.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="title" class="form-label fw-semibold">Judul Galeri <span class="text-danger">*</span></label>
                        <input
                            type="text"
                            id="title"
                            name="title"
                            value="{{ old('title') }}"
                            class="form-control @error('title') is-invalid @enderror"
                            placeholder="Contoh: Display Koleksi Sprei Terbaru"
                            required
                        >
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="category" class="form-label fw-semibold">Kategori (Opsional)</label>
                        <input
                            type="text"
                            id="category"
                            name="category"
                            value="{{ old('category') }}"
                            class="form-control @error('category') is-invalid @enderror"
                            placeholder="Contoh: Produk / Toko / Kegiatan"
                        >
                        @error('category')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label for="caption" class="form-label fw-semibold">Keterangan (Opsional)</label>
                        <textarea
                            id="caption"
                            name="caption"
                            rows="3"
                            class="form-control @error('caption') is-invalid @enderror"
                            placeholder="Tambahkan keterangan singkat foto..."
                        >{{ old('caption') }}</textarea>
                        @error('caption')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-8">
                        <label for="image" class="form-label fw-semibold">Gambar Galeri <span class="text-danger">*</span></label>
                        <input
                            type="file"
                            id="image"
                            name="image"
                            accept=".jpg,.jpeg,.png,.webp,image/*"
                            class="form-control @error('image') is-invalid @enderror"
                            required
                        >
                        <div class="form-text">Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.</div>
                        @error('image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <hr class="my-4">

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('admin.galleries.index') }}" class="btn btn-light border">Batal</a>
                    <button type="submit" class="btn btn-primary">Simpan Galeri</button>
                </div>
            </form>
        </div>
    </div>
@endsection