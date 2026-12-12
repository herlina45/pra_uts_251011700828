@extends('layouts.admin')

@section('title', 'Edit Artikel')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Edit Artikel</h3>
            <p class="text-muted mb-0">Perbarui konten artikel, status publikasi, atau gambar.</p>
        </div>
        <a href="{{ route('admin.articles.index') }}" class="btn btn-outline-secondary">
            &larr; Kembali
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <form action="{{ route('admin.articles.update', $article) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row g-3">
                    <div class="col-md-8">
                        <label for="title" class="form-label fw-semibold">Judul Artikel <span class="text-danger">*</span></label>
                        <input
                            type="text"
                            id="title"
                            name="title"
                            value="{{ old('title', $article->title) }}"
                            class="form-control @error('title') is-invalid @enderror"
                            required
                        >
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="status" class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
                        @php($selectedStatus = old('status', $article->status))
                        <select
                            id="status"
                            name="status"
                            class="form-select @error('status') is-invalid @enderror"
                        >
                            <option value="draft" {{ $selectedStatus === 'draft' ? 'selected' : '' }}>Draft</option>
                            <option value="published" {{ $selectedStatus === 'published' ? 'selected' : '' }}>Published</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label for="excerpt" class="form-label fw-semibold">Ringkasan Singkat (Opsional)</label>
                        <textarea
                            id="excerpt"
                            name="excerpt"
                            rows="2"
                            class="form-control @error('excerpt') is-invalid @enderror"
                        >{{ old('excerpt', $article->excerpt) }}</textarea>
                        @error('excerpt')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label for="content" class="form-label fw-semibold">Isi Artikel <span class="text-danger">*</span></label>
                        <textarea
                            id="content"
                            name="content"
                            rows="6"
                            class="form-control @error('content') is-invalid @enderror"
                            required
                        >{{ old('content', $article->content) }}</textarea>
                        @error('content')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-8">
                        <label for="image" class="form-label fw-semibold">Ganti Gambar Artikel (Opsional)</label>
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

                        @if ($article->image)
                            <div class="mt-3">
                                <div class="small text-muted mb-1">Gambar saat ini:</div>
                                <img
                                    src="{{ asset('images/articles/' . $article->image) }}"
                                    alt="{{ $article->title }}"
                                    class="img-thumbnail"
                                    style="width: 110px; height: 110px; object-fit: cover;"
                                >
                            </div>
                        @endif
                    </div>
                </div>

                <hr class="my-4">

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('admin.articles.index') }}" class="btn btn-light border">Batal</a>
                    <button type="submit" class="btn btn-primary">Perbarui Artikel</button>
                </div>
            </form>
        </div>
    </div>
@endsection