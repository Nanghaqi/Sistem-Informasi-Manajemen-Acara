@extends('admin.layouts.template')

@section('title', 'Detail Event')
@section('page-title', 'Detail Event: ' . $event->judul)

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-calendar-event me-2"></i>Informasi Event
                    </h5>
                    <div>
                        <span class="badge bg-{{ $event->status_aktif ? 'success' : 'danger' }}">
                            {{ $event->status_aktif ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <!-- Event Image -->
                   @if($event->gambar)
                        <div class="col-md-8 mb-4">
                            <img src="{{ asset('uploads/event/' . $event->gambar) }}"
                                alt="{{ $event->judul }}"
                                class="img-fluid rounded"
                                style="max-height: 300px; width: 100%; object-fit: cover;">
                        </div>
                    @endif


                    <!-- Event Details -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-muted">Judul Event</label>
                        <p class="fs-5 fw-bold">{{ $event->judul }}</p>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label text-muted">Kategori</label>
                        <p class="fs-5">
                            <span class="badge bg-info">{{ $event->kategori->nama_kategori ?? '-' }}</span>
                        </p>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label text-muted">Tanggal & Waktu</label>
                        <p class="fs-5">
                            <i class="bi bi-calendar3 me-2"></i>{{ $event->tanggal_waktu->format('d F Y') }}
                            <br>
                            <small class="text-muted">
                                <i class="bi bi-clock me-1"></i>{{ $event->tanggal_waktu->format('H:i') }} WIB
                            </small>
                        </p>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label text-muted">Lokasi</label>
                        <p class="fs-5">
                            <i class="bi bi-geo-alt me-2"></i>{{ $event->lokasi }}
                        </p>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label text-muted">Harga</label>
                        <p class="fs-5 fw-bold {{ $event->harga == 0 ? 'text-success' : 'text-primary' }}">
                            {{ $event->harga == 0 ? 'Gratis' : $event->harga_format }}
                        </p>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label text-muted">Kapasitas</label>
                        @php
                            $terisi = $event->kapasitas - $event->kuota_tersedia;
                            $persentase = $event->kapasitas > 0 ? ($terisi / $event->kapasitas) * 100 : 0;

                            if ($persentase >= 95) $widthClass = 'w-100';
                            elseif ($persentase >= 90) $widthClass = 'w-95';
                            elseif ($persentase >= 85) $widthClass = 'w-90';
                            elseif ($persentase >= 80) $widthClass = 'w-85';
                            elseif ($persentase >= 75) $widthClass = 'w-80';
                            elseif ($persentase >= 70) $widthClass = 'w-75';
                            elseif ($persentase >= 65) $widthClass = 'w-70';
                            elseif ($persentase >= 60) $widthClass = 'w-65';
                            elseif ($persentase >= 55) $widthClass = 'w-60';
                            elseif ($persentase >= 50) $widthClass = 'w-55';
                            elseif ($persentase >= 45) $widthClass = 'w-50';
                            elseif ($persentase >= 40) $widthClass = 'w-45';
                            elseif ($persentase >= 35) $widthClass = 'w-40';
                            elseif ($persentase >= 30) $widthClass = 'w-35';
                            elseif ($persentase >= 25) $widthClass = 'w-30';
                            elseif ($persentase >= 20) $widthClass = 'w-25';
                            elseif ($persentase >= 15) $widthClass = 'w-20';
                            elseif ($persentase >= 10) $widthClass = 'w-15';
                            elseif ($persentase >= 5) $widthClass = 'w-10';
                            else $widthClass = 'w-5';
                        @endphp

                        <div class="d-flex align-items-center">
                            <div class="progress flex-grow-1" style="height: 20px;">
                                <div class="progress-bar {{ $widthClass }}"
                                    role="progressbar"
                                    aria-valuenow="{{ $persentase }}"
                                    aria-valuemin="0"
                                    aria-valuemax="100">
                                    {{ $terisi }}/{{ $event->kapasitas }}
                                </div>
                            </div>
                        </div>
                        <small class="text-muted mt-1 d-block">
                            Tersisa: {{ $event->kuota_tersedia }} kursi
                        </small>
                    </div>

                    <!-- Description -->
                    <div class="col-md-12 mb-3">
                        <label class="form-label text-muted">Deskripsi Event</label>
                        <div class="border rounded p-3 bg-light">
                            {!! nl2br(e($event->deskripsi)) !!}
                        </div>
                    </div>

                    <!-- Created/Updated Info -->
                    <div class="col-md-12">
                        <hr>
                        <div class="row">
                            <div class="col-md-6">
                                <small class="text-muted">
                                    <i class="bi bi-calendar-plus me-1"></i>
                                    Dibuat: {{ $event->created_at->format('d/m/Y H:i') }}
                                </small>
                            </div>
                            <div class="col-md-6 text-end">
                                <small class="text-muted">
                                    <i class="bi bi-calendar-check me-1"></i>
                                    Diperbarui: {{ $event->updated_at->format('d/m/Y H:i') }}
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Sidebar - Actions & Info -->
    <div class="col-md-4">
        <!-- Actions Card -->
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="card-title mb-0">
                    <i class="bi bi-gear me-2"></i>Aksi
                </h6>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('admin.event.edit', $event->id) }}" class="btn btn-warning">
                        <i class="bi bi-pencil-square me-2"></i>Edit Event
                    </a>
                    <button onclick="confirmDelete('delete-form-{{ $event->id }}')" class="btn btn-danger">
                        <i class="bi bi-trash me-2"></i>Hapus Event
                    </button>
                    <a href="{{ route('admin.event.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left me-2"></i>Kembali ke Daftar
                    </a>
                </div>

                <form id="delete-form-{{ $event->id }}"
                      action="{{ route('admin.event.destroy', $event->id) }}"
                      method="POST" class="d-none">
                    @csrf
                    @method('DELETE')
                </form>
            </div>
        </div>

        <!-- Statistics Card -->
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="card-title mb-0">
                    <i class="bi bi-graph-up me-2"></i>Statistik Pendaftaran
                </h6>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-6 mb-3">
                        <div class="p-3 bg-primary bg-opacity-10 rounded">
                            <h4 class="mb-0 text-primary">{{ $event->pendaftaran->count() }}</h4>
                            <small>Total Pendaftar</small>
                        </div>
                    </div>
                    <div class="col-6 mb-3">
                        <div class="p-3 bg-success bg-opacity-10 rounded">
                            <h4 class="mb-0 text-success">
                                {{ $event->pendaftaran->where('status', 'terkonfirmasi')->count() }}
                            </h4>
                            <small>Terkonfirmasi</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 bg-warning bg-opacity-10 rounded">
                            <h4 class="mb-0 text-warning">
                                {{ $event->pendaftaran->where('status', 'menunggu')->count() }}
                            </h4>
                            <small>Menunggu</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 bg-danger bg-opacity-10 rounded">
                            <h4 class="mb-0 text-danger">
                                {{ $event->pendaftaran->where('status', 'batal')->count() }}
                            </h4>
                            <small>Dibatalkan</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Links -->
        <div class="card">
            <div class="card-header">
                <h6 class="card-title mb-0">
                    <i class="bi bi-link-45deg me-2"></i>Tautan Cepat
                </h6>
            </div>
            <div class="card-body">
                <div class="list-group list-group-flush">
                    <a href="{{ route('admin.pendaftaran.create') }}?event_id={{ $event->id }}"
                       class="list-group-item list-group-item-action">
                        <i class="bi bi-person-plus me-2"></i>Tambah Peserta Manual
                    </a>
                    <a href="#" class="list-group-item list-group-item-action">
                        <i class="bi bi-printer me-2"></i>Cetak Daftar Peserta
                    </a>
                    <a href="#" class="list-group-item list-group-item-action">
                        <i class="bi bi-envelope me-2"></i>Kirim Notifikasi
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Registrations Table -->
<div class="row mt-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-people me-2"></i>Daftar Peserta Terdaftar
                    </h5>
                    <span class="badge bg-primary">
                        {{ $pendaftaran->count() }} Peserta
                    </span>
                </div>
            </div>
            <div class="card-body">
                @if($pendaftaran->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Nama Peserta</th>
                                <th>Email</th>
                                <th>Telepon</th>
                                <th>Status</th>
                                <th>Tanggal Daftar</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pendaftaran as $daftar)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    <strong>{{ $daftar->peserta->nama_lengkap }}</strong>
                                    @if($daftar->peserta->institusi)
                                    <br><small class="text-muted">{{ $daftar->peserta->institusi }}</small>
                                    @endif
                                </td>
                                <td>{{ $daftar->peserta->email }}</td>
                                <td>{{ $daftar->peserta->nomor_telepon }}</td>
                                <td>
                                    @php
                                        $statusColors = [
                                            'menunggu' => 'warning',
                                            'terkonfirmasi' => 'success',
                                            'hadir' => 'info',
                                            'batal' => 'danger'
                                        ];
                                    @endphp
                                    <span class="badge bg-{{ $statusColors[$daftar->status] ?? 'secondary' }}">
                                        {{ ucfirst($daftar->status) }}
                                    </span>
                                </td>
                                <td>{{ $daftar->created_at->format('d/m/Y H:i') }}</td>
                                <td>
                                    <a href="{{ route('admin.pendaftaran.show', $daftar->id) }}"
                                       class="btn btn-sm btn-info" title="Detail">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="text-center py-4">
                    <i class="bi bi-people display-4 text-muted mb-3"></i>
                    <h5 class="text-muted">Belum ada peserta yang terdaftar</h5>
                    <p class="text-muted">Event ini belum memiliki peserta terdaftar</p>
                    <a href="{{ route('admin.pendaftaran.create') }}?event_id={{ $event->id }}"
                       class="btn btn-primary">
                        <i class="bi bi-person-plus me-2"></i>Tambah Peserta Pertama
                    </a>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
