@extends('layouts.admin')

@section('title', 'Buat Profil Perusahaan')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Buat Profil Utama Butik Ceria</h3>
            <p class="text-muted mb-0">Isi informasi utama perusahaan Butik Ceria.</p>
        </div>
        <a href="{{ route('admin.company-profile.index') }}" class="btn btn-outline-secondary">
            &larr; Kembali
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <form action="{{ route('admin.company-profile.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="company_name" class="form-label fw-semibold">Nama Perusahaan <span class="text-danger">*</span></label>
                        <input
                            type="text"
                            id="company_name"
                            name="company_name"
                            value="{{ old('company_name', 'Butik Ceria') }}"
                            class="form-control @error('company_name') is-invalid @enderror"
                            required
                        >
                        @error('company_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="tagline" class="form-label fw-semibold">Tagline (Opsional)</label>
                        <input
                            type="text"
                            id="tagline"
                            name="tagline"
                            value="{{ old('tagline') }}"
                            class="form-control @error('tagline') is-invalid @enderror"
                            placeholder="Contoh: Hangat, Lembut, dan Nyaman untuk Keluarga"
                        >
                        @error('tagline')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label for="about" class="form-label fw-semibold">Tentang Perusahaan <span class="text-danger">*</span></label>
                        <textarea
                            id="about"
                            name="about"
                            rows="4"
                            class="form-control @error('about') is-invalid @enderror"
                            placeholder="Deskripsi profil usaha Butik Ceria..."
                            required
                        >{{ old('about') }}</textarea>
                        @error('about')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="vision" class="form-label fw-semibold">Visi (Opsional)</label>
                        <textarea
                            id="vision"
                            name="vision"
                            rows="3"
                            class="form-control @error('vision') is-invalid @enderror"
                        >{{ old('vision') }}</textarea>
                        @error('vision')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="mission" class="form-label fw-semibold">Misi (Opsional)</label>
                        <textarea
                            id="mission"
                            name="mission"
                            rows="3"
                            class="form-control @error('mission') is-invalid @enderror"
                        >{{ old('mission') }}</textarea>
                        @error('mission')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label for="address" class="form-label fw-semibold">Alamat (Opsional)</label>
                        <textarea
                            id="address"
                            name="address"
                            rows="2"
                            class="form-control @error('address') is-invalid @enderror"
                        >{{ old('address') }}</textarea>
                        @error('address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="phone" class="form-label fw-semibold">Telepon (Opsional)</label>
                        <input
                            type="text"
                            id="phone"
                            name="phone"
                            value="{{ old('phone') }}"
                            class="form-control @error('phone') is-invalid @enderror"
                        >
                        @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="whatsapp" class="form-label fw-semibold">WhatsApp (Opsional)</label>
                        <input
                            type="text"
                            id="whatsapp"
                            name="whatsapp"
                            value="{{ old('whatsapp') }}"
                            class="form-control @error('whatsapp') is-invalid @enderror"
                        >
                        @error('whatsapp')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="email" class="form-label fw-semibold">Email (Opsional)</label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            class="form-control @error('email') is-invalid @enderror"
                        >
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="instagram" class="form-label fw-semibold">Instagram (Opsional)</label>
                        <input
                            type="text"
                            id="instagram"
                            name="instagram"
                            value="{{ old('instagram') }}"
                            class="form-control @error('instagram') is-invalid @enderror"
                            placeholder="Contoh: @butikceria"
                        >
                        @error('instagram')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="logo" class="form-label fw-semibold">Logo Perusahaan (Opsional)</label>
                        <input
                            type="file"
                            id="logo"
                            name="logo"
                            accept=".jpg,.jpeg,.png,.webp,image/*"
                            class="form-control @error('logo') is-invalid @enderror"
                        >
                        <div class="form-text">Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.</div>
                        @error('logo')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <hr class="my-4">

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('admin.company-profile.index') }}" class="btn btn-light border">Batal</a>
                    <button type="submit" class="btn btn-primary">Simpan Profil</button>
                </div>
            </form>
        </div>
    </div>
@endsection