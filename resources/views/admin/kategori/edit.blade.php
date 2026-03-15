@extends('admin.layouts.template')

@section('title', 'Edit Kategori')
@section('page-title', 'Edit Kategori: ' . $kategori->nama_kategori)

@section('content')
<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="bi bi-pencil-square me-2"></i>Form Edit Kategori
                </h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.kategori.update', $kategori->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="nama_kategori" class="form-label">
                            Nama Kategori <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control @error('nama_kategori') is-invalid @enderror"
                               id="nama_kategori" name="nama_kategori"
                               value="{{ old('nama_kategori', $kategori->nama_kategori) }}"
                               placeholder="Contoh: Seminar, Workshop, Webinar" required>
                        @error('nama_kategori')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="deskripsi" class="form-label">Deskripsi</label>
                        <textarea class="form-control @error('deskripsi') is-invalid @enderror"
                                  id="deskripsi" name="deskripsi" rows="3">{{ old('deskripsi', $kategori->deskripsi) }}</textarea>
                        @error('deskripsi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Informasi</label>
                        <div class="border rounded p-3 bg-light">
                            <small class="d-block"><strong>Slug:</strong> {{ $kategori->slug }}</small>
                            <small class="d-block"><strong>Dibuat:</strong> {{ $kategori->created_at->format('d/m/Y H:i') }}</small>
                            <small class="d-block"><strong>Diperbarui:</strong> {{ $kategori->updated_at->format('d/m/Y H:i') }}</small>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.kategori.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left me-2"></i>Kembali
                        </a>
                        <div>
                            <a href="{{ route('admin.kategori.show', $kategori->id) }}" class="btn btn-info me-2">
                                <i class="bi bi-eye me-2"></i>Lihat
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save me-2"></i>Perbarui
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h6 class="card-title mb-0">
                    <i class="bi bi-calendar-event me-2"></i>Event dalam Kategori Ini
                </h6>
            </div>
            <div class="card-body">
                @php
                    $events = $kategori->events()->latest()->take(5)->get();
                @endphp

                @if($events->count() > 0)
                <div class="list-group">
                    @foreach($events as $event)
                    <a href="{{ route('admin.event.show', $event->id) }}" class="list-group-item list-group-item-action">
                        <div class="d-flex w-100 justify-content-between">
                            <h6 class="mb-1">{{ $event->judul }}</h6>
                            <small class="text-muted">{{ $event->tanggal_waktu->format('d/m/Y') }}</small>
                        </div>
                        <p class="mb-1 text-muted">{{ Str::limit($event->deskripsi, 60) }}</p>
                        <small class="text-muted">
                            <i class="bi bi-people me-1"></i>{{ $event->pendaftaran->count() }} peserta
                        </small>
                    </a>
                    @endforeach
                </div>

                <div class="text-center mt-3">
                    <a href="{{ route('admin.kategori.show', $kategori->id) }}" class="btn btn-outline-primary btn-sm">
                        Lihat Semua Event ({{ $kategori->events->count() }})
                    </a>
                </div>
                @else
                <div class="text-center py-4">
                    <i class="bi bi-calendar-x display-4 text-muted mb-3"></i>
                    <h6 class="text-muted">Belum ada event dalam kategori ini</h6>
                    <p class="text-muted">Event yang dibuat dengan kategori ini akan muncul di sini</p>
                </div>
                @endif

                <div class="alert alert-warning mt-3">
                    <h6><i class="bi bi-exclamation-triangle me-2"></i>Perhatian:</h6>
                    <ul class="mb-0 ps-3">
                        <li>Perubahan nama kategori akan mengubah slug</li>
                        <li>Event yang sudah ada akan otomatis menggunakan kategori baru</li>
                        <li>Tidak dapat menghapus kategori yang masih memiliki event</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
