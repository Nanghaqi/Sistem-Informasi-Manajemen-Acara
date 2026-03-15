@extends('admin.layouts.template')

@section('title', 'Detail Kategori')
@section('page-title', 'Detail Kategori: ' . $kategori->nama_kategori)

@section('content')
<div class="row">
    <div class="col-md-4">
        <!-- Info Card -->
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="card-title mb-0">
                    <i class="bi bi-info-circle me-2"></i>Informasi Kategori
                </h6>
            </div>
            <div class="card-body">
                <div class="text-center mb-4">
                    <div class="display-6 text-primary mb-2">
                        <i class="bi bi-tags"></i>
                    </div>
                    <h4>{{ $kategori->nama_kategori }}</h4>
                    <code class="text-muted">{{ $kategori->slug }}</code>
                </div>

                <div class="mb-3">
                    <label class="form-label text-muted">Deskripsi</label>
                    <div class="border rounded p-3 bg-light">
                        @if($kategori->deskripsi)
                            {{ $kategori->deskripsi }}
                        @else
                            <span class="text-muted">Tidak ada deskripsi</span>
                        @endif
                    </div>
                </div>

                <ul class="list-group list-group-flush">
                    <li class="list-group-item d-flex justify-content-between">
                        <span>Total Event</span>
                        <strong class="text-primary">{{ $kategori->events->count() }}</strong>
                    </li>
                    <li class="list-group-item d-flex justify-content-between">
                        <span>Dibuat</span>
                        <strong>{{ $kategori->created_at->format('d/m/Y H:i') }}</strong>
                    </li>
                    <li class="list-group-item d-flex justify-content-between">
                        <span>Diperbarui</span>
                        <strong>{{ $kategori->updated_at->format('d/m/Y H:i') }}</strong>
                    </li>
                </ul>

                <div class="d-grid gap-2 mt-3">
                    <a href="{{ route('admin.kategori.edit', $kategori->id) }}" class="btn btn-warning">
                        <i class="bi bi-pencil-square me-2"></i>Edit Kategori
                    </a>
                    <a href="{{ route('admin.kategori.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left me-2"></i>Kembali ke Daftar
                    </a>
                </div>
            </div>
        </div>

        <!-- Quick Stats -->
        <div class="card">
            <div class="card-header">
                <h6 class="card-title mb-0">
                    <i class="bi bi-graph-up me-2"></i>Statistik Cepat
                </h6>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-6 mb-3">
                        <div class="p-3 bg-primary bg-opacity-10 rounded">
                            <h4 class="mb-0 text-primary">{{ $events->total() }}</h4>
                            <small>Total Event</small>
                        </div>
                    </div>
                    <div class="col-6 mb-3">
                        @php
                            $activeEvents = $kategori->events()->where('status_aktif', true)->count();
                        @endphp
                        <div class="p-3 bg-success bg-opacity-10 rounded">
                            <h4 class="mb-0 text-success">{{ $activeEvents }}</h4>
                            <small>Aktif</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <!-- Events Table -->
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h6 class="card-title mb-0">
                        <i class="bi bi-calendar-event me-2"></i>Event dalam Kategori Ini
                    </h6>
                    <span class="badge bg-primary">
                        {{ $events->total() }} Event
                    </span>
                </div>
            </div>
            <div class="card-body">
                @if($events->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Judul Event</th>
                                <th>Tanggal</th>
                                <th>Lokasi</th>
                                <th>Harga</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($events as $event)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    <strong>{{ $event->judul }}</strong>
                                    <br><small class="text-muted">{{ Str::limit($event->deskripsi, 50) }}</small>
                                </td>
                                <td>{{ $event->tanggal_waktu->format('d/m/Y') }}</td>
                                <td>{{ $event->lokasi }}</td>
                                <td>{{ $event->harga_format }}</td>
                                <td>
                                    @if($event->status_aktif)
                                    <span class="badge bg-success">Aktif</span>
                                    @else
                                    <span class="badge bg-danger">Nonaktif</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('admin.event.show', $event->id) }}"
                                       class="btn btn-sm btn-info" title="Detail">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                @if($events->hasPages())
                <div class="d-flex justify-content-center mt-3">
                    {{ $events->links() }}
                </div>
                @endif
                @else
                <div class="text-center py-5">
                    <i class="bi bi-calendar-x display-4 text-muted mb-3"></i>
                    <h5 class="text-muted">Belum ada event dalam kategori ini</h5>
                    <p class="text-muted mb-4">Event yang dibuat dengan kategori ini akan muncul di sini</p>
                    <a href="{{ route('admin.event.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-circle me-2"></i>Tambah Event Baru
                    </a>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
