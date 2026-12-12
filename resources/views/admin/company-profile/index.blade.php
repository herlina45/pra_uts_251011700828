@extends('layouts.admin')

@section('title', 'Profil Perusahaan')

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-2">
        <div>
            <h3 class="fw-bold mb-1">Profil Perusahaan</h3>
            <p class="text-muted mb-0">Kelola satu profil utama Butik Ceria untuk informasi usaha dan kontak.</p>
        </div>

        @if ($profile)
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('admin.company-profile.edit', $profile) }}" class="btn btn-warning">
                    Edit Profil
                </a>
                <form
                    action="{{ route('admin.company-profile.destroy', $profile) }}"
                    method="POST"
                    onsubmit="return confirm('Yakin ingin menghapus profil perusahaan ini?');"
                >
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        Hapus Profil
                    </button>
                </form>
            </div>
        @else
            <a href="{{ route('admin.company-profile.create') }}" class="btn btn-primary">
                + Buat Profil Perusahaan
            </a>
        @endif
    </div>

    @if ($profile)
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <div class="row g-4">
                    <div class="col-md-3 text-center">
                        @if ($profile->logo)
                            <img
                                src="{{ asset('images/company/' . $profile->logo) }}"
                                alt="{{ $profile->company_name }}"
                                class="img-thumbnail mb-2"
                                style="max-width: 180px; max-height: 180px; object-fit: contain;"
                            >
                        @else
                            <div class="border rounded bg-light p-4 text-muted small mb-2">
                                Belum ada logo
                            </div>
                        @endif
                        <div class="fw-bold">{{ $profile->company_name }}</div>
                        @if ($profile->tagline)
                            <div class="text-muted small">{{ $profile->tagline }}</div>
                        @endif
                    </div>

                    <div class="col-md-9">
                        <div class="mb-3">
                            <div class="text-muted small fw-semibold">Tentang Butik Ceria</div>
                            <div class="mt-1">{!! nl2br(e($profile->about)) !!}</div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <div class="text-muted small fw-semibold">Visi</div>
                                <div class="mt-1">{!! $profile->vision ? nl2br(e($profile->vision)) : '<span class="text-muted">-</span>' !!}</div>
                            </div>
                            <div class="col-md-6">
                                <div class="text-muted small fw-semibold">Misi</div>
                                <div class="mt-1">{!! $profile->mission ? nl2br(e($profile->mission)) : '<span class="text-muted">-</span>' !!}</div>
                            </div>
                        </div>

                        <hr>

                        <div class="row g-3 small">
                            <div class="col-md-6">
                                <span class="text-muted fw-semibold">Alamat:</span>
                                <div>{{ $profile->address ?: '-' }}</div>
                            </div>
                            <div class="col-md-6">
                                <span class="text-muted fw-semibold">Email:</span>
                                <div>{{ $profile->email ?: '-' }}</div>
                            </div>
                            <div class="col-md-4">
                                <span class="text-muted fw-semibold">Telepon:</span>
                                <div>{{ $profile->phone ?: '-' }}</div>
                            </div>
                            <div class="col-md-4">
                                <span class="text-muted fw-semibold">WhatsApp:</span>
                                <div>{{ $profile->whatsapp ?: '-' }}</div>
                            </div>
                            <div class="col-md-4">
                                <span class="text-muted fw-semibold">Instagram:</span>
                                <div>{{ $profile->instagram ?: '-' }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center py-5">
                <h5 class="fw-semibold mb-2">Profil utama Butik Ceria belum tersedia</h5>
                <p class="text-muted mb-3">Silakan buat profil utama perusahaan terlebih dahulu.</p>
                <a href="{{ route('admin.company-profile.create') }}" class="btn btn-primary">
                    + Buat Profil Perusahaan
                </a>
            </div>
        </div>
    @endif
@endsection