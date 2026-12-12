@extends('layouts.admin')

@section('title', 'Manajemen Galeri')

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-2">
        <div>
            <h3 class="fw-bold mb-1">Manajemen Galeri</h3>
            <p class="text-muted mb-0">Kelola foto koleksi dan dokumentasi galeri Butik Ceria.</p>
        </div>
        <a href="{{ route('admin.galleries.create') }}" class="btn btn-primary">
            + Tambah Galeri
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 50px;">No</th>
                            <th style="width: 95px;">Gambar</th>
                            <th>Judul</th>
                            <th style="width: 140px;">Kategori</th>
                            <th>Keterangan</th>
                            <th style="width: 155px;" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($galleries as $index => $gallery)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    <img
                                        src="{{ asset('images/galleries/' . $gallery->image) }}"
                                        alt="{{ $gallery->title }}"
                                        class="img-thumbnail"
                                        style="width: 64px; height: 64px; object-fit: cover;"
                                    >
                                </td>
                                <td class="fw-semibold">{{ $gallery->title }}</td>
                                <td>{{ $gallery->category ?: '-' }}</td>
                                <td class="small text-muted">{{ $gallery->caption ?: '-' }}</td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-1">
                                        <a href="{{ route('admin.galleries.edit', $gallery) }}" class="btn btn-warning btn-sm">
                                            Edit
                                        </a>
                                        <form
                                            action="{{ route('admin.galleries.destroy', $gallery) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus galeri {{ addslashes($gallery->title) }}?');"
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
                                    Belum ada data galeri.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection