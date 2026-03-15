@extends('admin.layouts.template')

@section('title', 'Tambah Kategori')
@section('page-title', 'Tambah Kategori Baru')

@section('content')
<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="bi bi-plus-circle me-2"></i>Form Tambah Kategori
                </h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.kategori.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="nama_kategori" class="form-label">
                            Nama Kategori <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control @error('nama_kategori') is-invalid @enderror"
                               id="nama_kategori" name="nama_kategori"
                               value="{{ old('nama_kategori') }}"
                               placeholder="Contoh: Seminar, Workshop, Webinar" required>
                        @error('nama_kategori')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Nama kategori akan digunakan untuk mengelompokkan event</small>
                    </div>

                    <div class="mb-3">
                        <label for="deskripsi" class="form-label">Deskripsi</label>
                        <textarea class="form-control @error('deskripsi') is-invalid @enderror"
                                  id="deskripsi" name="deskripsi" rows="3"
                                  placeholder="Deskripsi singkat tentang kategori ini...">{{ old('deskripsi') }}</textarea>
                        @error('deskripsi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Opsional, maksimal 255 karakter</small>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.kategori.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left me-2"></i>Kembali
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-2"></i>Simpan Kategori
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h6 class="card-title mb-0">
                    <i class="bi bi-info-circle me-2"></i>Informasi
                </h6>
            </div>
            <div class="card-body">
                <div class="alert alert-info">
                    <h6><i class="bi bi-lightbulb me-2"></i>Tips:</h6>
                    <ul class="mb-0 ps-3">
                        <li>Nama kategori harus unik</li>
                        <li>Slug akan otomatis dibuat dari nama kategori</li>
                        <li>Kategori digunakan untuk mengelompokkan event</li>
                        <li>Kategori tidak dapat dihapus jika masih digunakan oleh event</li>
                    </ul>
                </div>

                <div class="mt-3">
                    <h6>Contoh Kategori:</h6>
                    <div class="list-group">
                        <div class="list-group-item">
                            <strong>Seminar</strong>
                            <small class="text-muted d-block">Pertemuan formal untuk presentasi dan diskusi</small>
                        </div>
                        <div class="list-group-item">
                            <strong>Workshop</strong>
                            <small class="text-muted d-block">Pelatihan praktis dengan hands-on experience</small>
                        </div>
                        <div class="list-group-item">
                            <strong>Webinar</strong>
                            <small class="text-muted d-block">Seminar online interaktif</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
