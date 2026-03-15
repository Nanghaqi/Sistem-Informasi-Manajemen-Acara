@extends('admin.layouts.template')

@section('title', 'Detail Pembayaran')
@section('page-title', 'Detail Pembayaran')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-credit-card me-2"></i>Informasi Pembayaran
                    </h5>
                    @php
                        $statusColors = [
                            'menunggu' => 'warning',
                            'terverifikasi' => 'success',
                            'ditolak' => 'danger'
                        ];
                    @endphp
                    <span class="badge bg-{{ $statusColors[$pembayaran->status] ?? 'secondary' }}">
                        {{ ucfirst($pembayaran->status) }}
                    </span>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <!-- Basic Info -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-muted">Jumlah Bayar</label>
                        <h4 class="text-primary">{{ $pembayaran->jumlah_bayar_format }}</h4>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-muted">Metode Pembayaran</label>
                        <h5>{{ $pembayaran->metode_pembayaran }}</h5>
                    </div>

                    <!-- Payment Proof -->
                    @if($pembayaran->bukti_pembayaran)
                    <div class="col-md-12 mb-3">
                        <label class="form-label text-muted">Bukti Pembayaran</label>
                        <div class="text-center">
                            <img src="{{ asset('storage/' . $pembayaran->bukti_pembayaran) }}"
                                 alt="Bukti Pembayaran"
                                 class="img-fluid rounded"
                                 style="max-height: 300px;">
                            <div class="mt-2">
                                <a href="{{ asset('storage/' . $pembayaran->bukti_pembayaran) }}"
                                   target="_blank" class="btn btn-sm btn-outline-info">
                                    <i class="bi bi-box-arrow-up-right me-1"></i>Buka di Tab Baru
                                </a>
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- Dates -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-muted">Tanggal Input</label>
                        <p class="mb-0">{{ $pembayaran->created_at->format('d/m/Y H:i') }}</p>
                    </div>
                    @if($pembayaran->tanggal_bayar)
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-muted">Tanggal Bayar</label>
                        <p class="mb-0">{{ $pembayaran->tanggal_bayar->format('d/m/Y H:i') }}</p>
                    </div>
                    @endif

                    <!-- Actions -->
                    @if($pembayaran->status == 'menunggu')
                    <div class="col-md-12 mt-4">
                        <div class="d-grid gap-2 d-md-flex">
                            <form action="{{ route('admin.pembayaran.verify', $pembayaran->id) }}"
                                  method="POST" class="me-2">
                                @csrf
                                @method('PUT')
                                <button type="submit" class="btn btn-success"
                                        onclick="return confirm('Verifikasi pembayaran ini?')">
                                    <i class="bi bi-check-circle me-2"></i>Verifikasi
                                </button>
                            </form>
                            <button type="button" class="btn btn-danger"
                                    data-bs-toggle="modal"
                                    data-bs-target="#rejectModal">
                                <i class="bi bi-x-circle me-2"></i>Tolak
                            </button>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <!-- Registration Info -->
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="card-title mb-0">
                    <i class="bi bi-ticket-perforated me-2"></i>Info Pendaftaran
                </h6>
            </div>
            <div class="card-body">
                <h6>{{ $pembayaran->pendaftaran->kode_pendaftaran }}</h6>
                <p class="mb-1">
                    <strong>Peserta:</strong><br>
                    {{ $pembayaran->pendaftaran->peserta->nama_lengkap }}<br>
                    <small class="text-muted">{{ $pembayaran->pendaftaran->peserta->email }}</small>
                </p>
                <p class="mb-1">
                    <strong>Event:</strong><br>
                    {{ $pembayaran->pendaftaran->event->judul }}<br>
                    <small class="text-muted">{{ $pembayaran->pendaftaran->event->tanggal_waktu->format('d/m/Y H:i') }}</small>
                </p>
                <p class="mb-0">
                    <strong>Harga Event:</strong><br>
                    {{ $pembayaran->pendaftaran->event->harga_format }}
                </p>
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
                <div class="d-grid gap-2">
                    <a href="{{ route('admin.pendaftaran.show', $pembayaran->pendaftaran_id) }}"
                       class="btn btn-outline-primary">
                        <i class="bi bi-eye me-2"></i>Lihat Pendaftaran
                    </a>
                    <a href="{{ route('admin.pembayaran.pending') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-2"></i>Kembali ke Pending
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

@if($pembayaran->status == 'menunggu')
<div class="modal fade" id="rejectModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tolak Pembayaran</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.pembayaran.reject', $pembayaran->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="alasan" class="form-label">Alasan Penolakan</label>
                        <textarea class="form-control" id="alasan" name="alasan" rows="3" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Tolak Pembayaran</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@endsection
