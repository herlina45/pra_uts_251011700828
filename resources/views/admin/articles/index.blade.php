@extends('layouts.admin')

@section('title', 'Manajemen Artikel')

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-2">
        <div>
            <h3 class="fw-bold mb-1">Manajemen Artikel / Berita</h3>
            <p class="text-muted mb-0">Kelola artikel dan berita Butik Ceria (status awal artikel baru adalah draft).</p>
        </div>
        <a href="{{ route('admin.articles.create') }}" class="btn btn-primary">
            + Tambah Artikel
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 50px;">No</th>
                            <th style="width: 90px;">Gambar</th>
                            <th>Judul &amp; Ringkasan</th>
                            <th style="width: 115px;" class="text-center">Status</th>
                            <th style="width: 150px;">Tanggal Terbit</th>
                            <th style="width: 155px;" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($articles as $index => $article)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    @if ($article->image)
                                        <img
                                            src="{{ asset('images/articles/' . $article->image) }}"
                                            alt="{{ $article->title }}"
                                            class="img-thumbnail"
                                            style="width: 64px; height: 64px; object-fit: cover;"
                                        >
                                    @else
                                        <span class="text-muted small">Tidak ada</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="fw-semibold">{{ $article->title }}</div>
                                    <div class="text-muted small">
                                        {{ $article->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($article->content), 100) }}
                                    </div>
                                </td>
                                <td class="text-center">
                                    @if ($article->status === 'published')
                                        <span class="badge text-bg-success">Published</span>
                                    @else
                                        <span class="badge text-bg-secondary">Draft</span>
                                    @endif
                                </td>
                                <td class="small">
                                    {{ $article->published_at ? $article->published_at->format('d-m-Y H:i') : '-' }}
                                </td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-1">
                                        <a href="{{ route('admin.articles.edit', $article) }}" class="btn btn-warning btn-sm">
                                            Edit
                                        </a>
                                        <form
                                            action="{{ route('admin.articles.destroy', $article) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus artikel {{ addslashes($article->title) }}?');"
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
                                <td colspan="6" class="text-center text-muted py-4">
                                    Belum ada data artikel.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection