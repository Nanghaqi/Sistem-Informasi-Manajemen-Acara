@extends('admin.layouts.template')

@section('title', 'Detail Pendaftaran')
@section('page-title', 'Detail Pendaftaran: ' . $pendaftaran->kode_pendaftaran)

@section('content')
<div class="row">
    <div class="col-md-4">
        <!-- Info Card -->
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="card-title mb-0">
                    <i class="bi bi-info-circle me-2"></i>Informasi Pendaftaran
                </h6>
            </div>
            <div class="card-body">
                <div class="text-center mb-4">
                    <div class="display-6 text-primary mb-2">
                        <i class="bi bi-ticket-perforated"></i>
                    </div>
                    <h4>{{ $pendaftaran->kode_pendaftaran }}</h4>
                    @php
                        $statusColors = [
                            'menunggu' => 'warning',
                            'terkonfirmasi' => 'success',
                            'hadir' => 'info',
                            'batal' => 'danger'
                        ];
                    @endphp
                    <span class="badge bg-{{ $statusColors[$pendaftaran->status] ?? 'secondary' }} mt-2">
                        {{ ucfirst($pendaftaran->status) }}
                    </span>
                </div>

                <!-- Details -->
                <div class="mb-3">
                    <h6>Detail:</h6>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between">
                            <span>Tanggal Daftar:</span>
                            <strong>{{ $pendaftaran->created_at->format('d/m/Y H:i') }}</strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <span>Terakhir Update:</span>
                            <strong>{{ $pendaftaran->updated_at->format('d/m/Y H:i') }}</strong>
                        </li>
                        <li class="list-group-item">
                            <span>Catatan:</span>
                            <p class="mt-1 mb-0">{{ $pendaftaran->catatan ?? '-' }}</p>
                        </li>
                    </ul>
                </div>

                <!-- Action Buttons -->
                <div class="d-grid gap-2">
                    <a href="{{ route('admin.pendaftaran.edit', $pendaftaran->id) }}" class="btn btn-warning">
                        <i class="bi bi-pencil-square me-2"></i>Edit Pendaftaran
                    </a>
                    <a href="{{ route('admin.pendaftaran.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left me-2"></i>Kembali ke Daftar
                    </a>
                </div>
            </div>
        </div>

        <!-- Status Update -->
        <div class="card">
            <div class="card-header">
                <h6 class="card-title mb-0">
                    <i class="bi bi-arrow-repeat me-2"></i>Update Status
                </h6>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.pendaftaran.status', $pendaftaran->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="status" class="form-label">Ubah Status</label>
                        <select class="form-select" id="status" name="status" required>
                            <option value="menunggu" {{ $pendaftaran->status == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                            <option value="terkonfirmasi" {{ $pendaftaran->status == 'terkonfirmasi' ? 'selected' : '' }}>Terkonfirmasi</option>
                            <option value="hadir" {{ $pendaftaran->status == 'hadir' ? 'selected' : '' }}>Hadir</option>
                            <option value="batal" {{ $pendaftaran->status == 'batal' ? 'selected' : '' }}>Batal</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-check-circle me-2"></i>Update Status
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <!-- Event Info -->
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="card-title mb-0">
                    <i class="bi bi-calendar-event me-2"></i>Informasi Event
                </h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-8">
                        <h5>{{ $pendaftaran->event->judul }}</h5>
                        <p class="text-muted">{{ $pendaftaran->event->deskripsi }}</p>

                        <div class="row">
                            <div class="col-md-6">
                                <small class="text-muted d-block">
                                    <i class="bi bi-calendar3 me-2"></i>
                                    {{ $pendaftaran->event->tanggal_waktu->format('d F Y') }}
                                </small>
                                <small class="text-muted d-block">
                                    <i class="bi bi-clock me-2"></i>
                                    {{ $pendaftaran->event->tanggal_waktu->format('H:i') }} WIB
                                </small>
                            </div>
                            <div class="col-md-6">
                                <small class="text-muted d-block">
                                    <i class="bi bi-geo-alt me-2"></i>
                                    {{ $pendaftaran->event->lokasi }}
                                </small>
                                <small class="text-muted d-block">
                                    <i class="bi bi-cash-coin me-2"></i>
                                    {{ $pendaftaran->event->harga_format }}
                                </small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 text-end">
                        <a href="{{ route('admin.event.show', $pendaftaran->event->id) }}"
                           class="btn btn-outline-primary btn-sm">
                            <i class="bi bi-box-arrow-up-right me-1"></i>Lihat Event
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Peserta Info -->
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="card-title mb-0">
                    <i class="bi bi-person-badge me-2"></i>Informasi Peserta
                </h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3 text-center">
                        <div class="display-6 text-primary mb-2">
                            <i class="bi bi-person-circle"></i>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <h5>{{ $pendaftaran->peserta->nama_lengkap }}</h5>
                        <p class="text-muted mb-1">
                            <i class="bi bi-envelope me-2"></i>{{ $pendaftaran->peserta->email }}
                        </p>
                        <p class="text-muted mb-1">
                            <i class="bi bi-telephone me-2"></i>{{ $pendaftaran->peserta->nomor_telepon }}
                        </p>
                        @if($pendaftaran->peserta->institusi)
                        <p class="text-muted mb-1">
                            <i class="bi bi-building me-2"></i>{{ $pendaftaran->peserta->institusi }}
                        </p>
                        @endif
                    </div>
                    <div class="col-md-3 text-end">
                        <a href="{{ route('admin.peserta.show', $pendaftaran->peserta->id) }}"
                           class="btn btn-outline-primary btn-sm">
                            <i class="bi bi-person-lines-fill me-1"></i>Profil Lengkap
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pembayaran Info -->
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h6 class="card-title mb-0">
                        <i class="bi bi-credit-card me-2"></i>Informasi Pembayaran
                    </h6>
                    @if(!$pendaftaran->pembayaran)
                    <a href="{{ route('admin.pembayaran.create') }}?pendaftaran_id={{ $pendaftaran->id }}"
                       class="btn btn-sm btn-primary">
                        <i class="bi bi-plus-circle me-1"></i>Tambah Pembayaran
                    </a>
                    @endif
                </div>
            </div>
            <div class="card-body">
                @if($pendaftaran->pembayaran)
                <div class="row">
                    <div class="col-md-8">
                        <div class="row">
                            <div class="col-md-6 mb-2">
                                <small class="text-muted d-block">Status</small>
                                @php
                                    $paymentColors = [
                                        'menunggu' => 'warning',
                                        'terverifikasi' => 'success',
                                        'ditolak' => 'danger'
                                    ];
                                @endphp
                                <span class="badge bg-{{ $paymentColors[$pendaftaran->pembayaran->status] ?? 'secondary' }}">
                                    {{ ucfirst($pendaftaran->pembayaran->status) }}
                                </span>
                            </div>
                            <div class="col-md-6 mb-2">
                                <small class="text-muted d-block">Jumlah Bayar</small>
                                <strong>{{ $pendaftaran->pembayaran->jumlah_bayar_format }}</strong>
                            </div>
                            <div class="col-md-6 mb-2">
                                <small class="text-muted d-block">Metode</small>
                                <strong>{{ $pendaftaran->pembayaran->metode_pembayaran }}</strong>
                            </div>
                            <div class="col-md-6 mb-2">
                                <small class="text-muted d-block">Tanggal Bayar</small>
                                <strong>{{ $pendaftaran->pembayaran->tanggal_bayar ? $pendaftaran->pembayaran->tanggal_bayar->format('d/m/Y H:i') : '-' }}</strong>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 text-end">
                        @if($pendaftaran->pembayaran->bukti_pembayaran)
                        <a href="{{ asset('storage/' . $pendaftaran->pembayaran->bukti_pembayaran) }}"
                           target="_blank" class="btn btn-outline-info btn-sm mb-2">
                            <i class="bi bi-image me-1"></i>Lihat Bukti
                        </a>
                        @endif

                        @if($pendaftaran->pembayaran->status == 'menunggu')
                        <form action="{{ route('admin.pendaftaran.verifikasi', $pendaftaran->id) }}"
                              method="POST" class="d-inline">
                            @csrf
                            @method('PUT')
                            <button type="submit" class="btn btn-success btn-sm">
                                <i class="bi bi-check-circle me-1"></i>Verifikasi
                            </button>
                        </form>
                        @endif
                    </div>
                </div>
                @else
                <div class="text-center py-3">
                    <i class="bi bi-credit-card display-6 text-muted mb-3"></i>
                    <h6 class="text-muted">Belum ada data pembayaran</h6>
                    <p class="text-muted mb-3">Tambahkan informasi pembayaran untuk pendaftaran ini</p>
                    <a href="{{ route('admin.pembayaran.create') }}?pendaftaran_id={{ $pendaftaran->id }}"
                       class="btn btn-primary">
                        <i class="bi bi-plus-circle me-2"></i>Tambah Pembayaran
                    </a>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
