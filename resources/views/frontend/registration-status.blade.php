@extends('frontend.layouts.app')

@section('title', 'Status Pendaftaran')

@section('content')
    <section class="py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-header bg-white border-bottom">
                            <div class="d-flex justify-content-between align-items-center">
                                <h5 class="card-title mb-0">
                                    <i class="bi bi-ticket-perforated me-2"></i>Status Pendaftaran
                                </h5>
                                <a href="{{ route('registration.check') }}" class="btn btn-outline-secondary btn-sm">
                                    <i class="bi bi-arrow-left me-1"></i>Cek Lagi
                                </a>
                            </div>
                        </div>

                        <div class="card-body">
                            <!-- Status Badge -->
                            <div class="text-center mb-4">
                                @php
                                    $statusColors = [
                                        'menunggu' => 'warning',
                                        'terkonfirmasi' => 'success',
                                        'hadir' => 'info',
                                        'batal' => 'danger'
                                    ];
                                @endphp
                                <span class="badge bg-{{ $statusColors[$pendaftaran->status] ?? 'secondary' }} fs-6 px-4 py-2">
                                    {{ ucfirst($pendaftaran->status) }}
                                </span>

                                <div class="mt-3">
                                    <code class="fs-5">{{ $pendaftaran->kode_pendaftaran }}</code>
                                </div>
                            </div>

                            <!-- Registration Details -->
                            <div class="row">
                                <div class="col-md-6 mb-4">
                                    <div class="card h-100">
                                        <div class="card-header bg-light">
                                            <h6 class="mb-0"><i class="bi bi-calendar-event me-2"></i>Informasi Event</h6>
                                        </div>
                                        <div class="card-body">
                                            <h5>{{ $pendaftaran->event->judul }}</h5>
                                            <ul class="list-unstyled mb-0">
                                                <li class="mb-2">
                                                    <i class="bi bi-calendar3 me-2 text-muted"></i>
                                                    {{ $pendaftaran->event->tanggal_waktu->format('d F Y, H:i') }}
                                                </li>
                                                <li class="mb-2">
                                                    <i class="bi bi-geo-alt me-2 text-muted"></i>
                                                    {{ $pendaftaran->event->lokasi }}
                                                </li>
                                                <li class="mb-2">
                                                    <i class="bi bi-cash-coin me-2 text-muted"></i>
                                                    {{ $pendaftaran->event->harga_format }}
                                                </li>
                                                <li>
                                                    <i class="bi bi-tags me-2 text-muted"></i>
                                                    {{ $pendaftaran->event->kategori->nama_kategori }}
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6 mb-4">
                                    <div class="card h-100">
                                        <div class="card-header bg-light">
                                            <h6 class="mb-0"><i class="bi bi-person-badge me-2"></i>Informasi Peserta</h6>
                                        </div>
                                        <div class="card-body">
                                            <h5>{{ $pendaftaran->peserta->nama_lengkap }}</h5>
                                            <ul class="list-unstyled mb-0">
                                                <li class="mb-2">
                                                    <i class="bi bi-envelope me-2 text-muted"></i>
                                                    {{ $pendaftaran->peserta->email }}
                                                </li>
                                                <li class="mb-2">
                                                    <i class="bi bi-telephone me-2 text-muted"></i>
                                                    {{ $pendaftaran->peserta->nomor_telepon }}
                                                </li>
                                                @if($pendaftaran->peserta->institusi)
                                                <li class="mb-2">
                                                    <i class="bi bi-building me-2 text-muted"></i>
                                                    {{ $pendaftaran->peserta->institusi }}
                                                </li>
                                                @endif
                                                <li>
                                                    <i class="bi bi-clock me-2 text-muted"></i>
                                                    Tanggal Daftar: {{ $pendaftaran->created_at->format('d/m/Y H:i') }}
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Payment Status -->
                            <div class="card mb-4">
                                <div class="card-header bg-light">
                                    <h6 class="mb-0"><i class="bi bi-credit-card me-2"></i>Status Pembayaran</h6>
                                </div>
                                <div class="card-body">
                                    @if($pendaftaran->pembayaran)
                                        @php
                                            $paymentColors = [
                                                'menunggu' => 'warning',
                                                'terverifikasi' => 'success',
                                                'ditolak' => 'danger'
                                            ];
                                        @endphp
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <span class="badge bg-{{ $paymentColors[$pendaftaran->pembayaran->status] ?? 'secondary' }}">
                                                    {{ ucfirst($pendaftaran->pembayaran->status) }}
                                                </span>
                                                <span class="ms-3">
                                                    <strong>{{ $pendaftaran->pembayaran->jumlah_bayar_format }}</strong>
                                                    via {{ $pendaftaran->pembayaran->metode_pembayaran }}
                                                </span>
                                            </div>
                                            @if($pendaftaran->pembayaran->bukti_pembayaran)
                                            <a href="{{ asset('storage/' . $pendaftaran->pembayaran->bukti_pembayaran) }}"
                                               target="_blank" class="btn btn-outline-info btn-sm">
                                                <i class="bi bi-image me-1"></i>Lihat Bukti
                                            </a>
                                            @endif
                                        </div>
                                    @else
                                        <div class="text-center py-3">
                                            <i class="bi bi-credit-card display-6 text-muted mb-3"></i>
                                            <h6 class="text-muted">Belum ada data pembayaran</h6>
                                            <p class="text-muted mb-0">Silakan hubungi panitia untuk informasi pembayaran</p>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <!-- Actions -->
                            <div class="text-center">
                                <div class="btn-group" role="group">
                                    <button onclick="window.print()" class="btn btn-outline-primary">
                                        <i class="bi bi-printer me-2"></i>Cetak
                                    </button>
                                    <button onclick="shareRegistration()" class="btn btn-outline-info">
                                        <i class="bi bi-share me-2"></i>Bagikan
                                    </button>
                                    <a href="{{ route('profile.show', $pendaftaran->kode_pendaftaran) }}"
                                       class="btn btn-primary">
                                        <i class="bi bi-qr-code me-2"></i>Tampilkan QR Code
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Next Steps -->
                    <div class="card mt-4">
                        <div class="card-body">
                            <h6><i class="bi bi-info-circle me-2"></i>Langkah Selanjutnya</h6>
                            <div class="row mt-3">
                                @if($pendaftaran->status == 'menunggu')
                                <div class="col-md-6 mb-3">
                                    <div class="d-flex">
                                        <div class="flex-shrink-0">
                                            <i class="bi bi-1-circle fs-4 text-primary"></i>
                                        </div>
                                        <div class="flex-grow-1 ms-3">
                                            <h6>Lakukan Pembayaran</h6>
                                            <p class="text-muted mb-0">Selesaikan pembayaran sesuai instruksi panitia</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="d-flex">
                                        <div class="flex-shrink-0">
                                            <i class="bi bi-2-circle fs-4 text-primary"></i>
                                        </div>
                                        <div class="flex-grow-1 ms-3">
                                            <h6>Tunggu Verifikasi</h6>
                                            <p class="text-muted mb-0">Panitia akan memverifikasi pembayaran Anda</p>
                                        </div>
                                    </div>
                                </div>
                                @elseif($pendaftaran->status == 'terkonfirmasi')
                                <div class="col-md-12">
                                    <div class="alert alert-success">
                                        <h6><i class="bi bi-check-circle me-2"></i>Pendaftaran Terkonfirmasi!</h6>
                                        <p class="mb-0">
                                            Pendaftaran Anda sudah dikonfirmasi. Sampai jumpa di event!
                                        </p>
                                    </div>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
<script>
    function shareRegistration() {
        if (navigator.share) {
            navigator.share({
                title: 'Status Pendaftaran Event',
                text: 'Kode pendaftaran saya: {{ $pendaftaran->kode_pendaftaran }}',
                url: window.location.href
            });
        } else {
            // Fallback for browsers that don't support Web Share API
            alert('Share URL: ' + window.location.href);
        }
    }

    // Auto print if parameter exists
    @if(request('print'))
    window.onload = function() {
        window.print();
    };
    @endif
</script>
@endpush
