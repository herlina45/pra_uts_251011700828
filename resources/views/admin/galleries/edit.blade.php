@extends('layouts.admin')

@section('title', 'Edit Galeri')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Edit Item Galeri</h3>
            <p class="text-muted mb-0">Perbarui informasi atau ganti foto galeri.</p>
        </div>
        <a href="{{ route('admin.galleries.index') }}" class="btn btn-outline-secondary">
            &larr; Kembali
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <form action="{{ route('admin.galleries.update', $gallery) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="title" class="form-label fw-semibold">Judul Galeri <span class="text-danger">*</span></label>
                        <input
                            type="text"
                            id="title"
                            name="title"
                            value="{{ old('title', $gallery->title) }}"
                            class="form-control @error('title') is-invalid @enderror"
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
                            value="{{ old('category', $gallery->category) }}"
                            class="form-control @error('category') is-invalid @enderror"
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
                        >{{ old('caption', $gallery->caption) }}</textarea>
                        @error('caption')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-8">
                        <label for="image" class="form-label fw-semibold">Ganti Gambar Galeri (Opsional)</label>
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

                        <div class="mt-3">
                            <div class="small text-muted mb-1">Gambar saat ini:</div>
                            <img
                                src="{{ asset('images/galleries/' . $gallery->image) }}"
                                alt="{{ $gallery->title }}"
                                class="img-thumbnail"
                                style="width: 110px; height: 110px; object-fit: cover;"
                            >
                        </div>
                    </div>
                </div>

                <hr class="my-4">

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('admin.galleries.index') }}" class="btn btn-light border">Batal</a>
                    <button type="submit" class="btn btn-primary">Perbarui Galeri</button>
                </div>
            </form>
        </div>
    </div>
@endsection