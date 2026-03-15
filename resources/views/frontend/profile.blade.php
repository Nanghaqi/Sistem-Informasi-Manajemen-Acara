@extends('frontend.layouts.app')

@section('title', 'Profil Pendaftaran')
@php
use SimpleSoftwareIO\QrCode\Facades\QrCode;
@endphp
@section('content')
    <section class="py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-header bg-white border-bottom">
                            <div class="d-flex justify-content-between align-items-center">
                                <h5 class="card-title mb-0">
                                    <i class="bi bi-qr-code me-2"></i>Profil Pendaftaran
                                </h5>
                                @php
                                    $statusColors = [
                                        'menunggu' => 'warning',
                                        'terkonfirmasi' => 'success',
                                        'hadir' => 'info',
                                        'batal' => 'danger'
                                    ];
                                @endphp
                                <span class="badge bg-{{ $statusColors[$pendaftaran->status] ?? 'secondary' }}">
                                    {{ ucfirst($pendaftaran->status) }}
                                </span>
                            </div>
                        </div>

                        <div class="card-body">
                            <!-- QR Code Section -->
                           <div class="text-center mb-5">
                                <div class="qr-code-container mb-3">
                                    {!! QrCode::size(200)->generate(json_encode([
                                        'code' => $pendaftaran->kode_pendaftaran,
                                        'name' => $pendaftaran->peserta->nama_lengkap,
                                        'event' => $pendaftaran->event->judul,
                                        'date' => $pendaftaran->event->tanggal_waktu->format('Y-m-d H:i')
                                    ])) !!}
                                </div>
                                <h4 class="mb-2">{{ $pendaftaran->kode_pendaftaran }}</h4>
                                <p class="text-muted mb-0">Scan QR Code untuk validasi kehadiran</p>
                            </div>


                            <!-- Event & Participant Info -->
                            <div class="row">
                                <div class="col-md-6 mb-4">
                                    <div class="card h-100">
                                        <div class="card-body">
                                            <h6 class="card-title text-muted mb-3">Event</h6>
                                            <h5 class="mb-3">{{ $pendaftaran->event->judul }}</h5>
                                            <ul class="list-unstyled mb-0">
                                                <li class="mb-2">
                                                    <i class="bi bi-calendar3 me-2"></i>
                                                    {{ $pendaftaran->event->tanggal_waktu->format('d F Y') }}
                                                </li>
                                                <li class="mb-2">
                                                    <i class="bi bi-clock me-2"></i>
                                                    {{ $pendaftaran->event->tanggal_waktu->format('H:i') }} WIB
                                                </li>
                                                <li>
                                                    <i class="bi bi-geo-alt me-2"></i>
                                                    {{ $pendaftaran->event->lokasi }}
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6 mb-4">
                                    <div class="card h-100">
                                        <div class="card-body">
                                            <h6 class="card-title text-muted mb-3">Peserta</h6>
                                            <h5 class="mb-3">{{ $pendaftaran->peserta->nama_lengkap }}</h5>
                                            <ul class="list-unstyled mb-0">
                                                <li class="mb-2">
                                                    <i class="bi bi-envelope me-2"></i>
                                                    {{ $pendaftaran->peserta->email }}
                                                </li>
                                                <li class="mb-2">
                                                    <i class="bi bi-telephone me-2"></i>
                                                    {{ $pendaftaran->peserta->nomor_telepon }}
                                                </li>
                                                @if($pendaftaran->peserta->institusi)
                                                <li>
                                                    <i class="bi bi-building me-2"></i>
                                                    {{ $pendaftaran->peserta->institusi }}
                                                </li>
                                                @endif
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Instructions -->
                            <div class="card mt-4">
                                <div class="card-body">
                                    <h6><i class="bi bi-info-circle me-2"></i>Petunjuk Penggunaan</h6>
                                    <div class="row mt-3">
                                        <div class="col-md-4 mb-3">
                                            <div class="text-center">
                                                <div class="display-6 text-primary mb-2">
                                                    <i class="bi bi-phone"></i>
                                                </div>
                                                <h6>Tampilkan QR Code</h6>
                                                <small class="text-muted">Tunjukkan QR Code saat check-in</small>
                                            </div>
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <div class="text-center">
                                                <div class="display-6 text-primary mb-2">
                                                    <i class="bi bi-printer"></i>
                                                </div>
                                                <h6>Cetak Tiket</h6>
                                                <small class="text-muted">Bawa tiket cetak jika diperlukan</small>
                                            </div>
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <div class="text-center">
                                                <div class="display-6 text-primary mb-2">
                                                    <i class="bi bi-save"></i>
                                                </div>
                                                <h6>Simpan Data</h6>
                                                <small class="text-muted">Screenshot halaman ini</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="d-flex justify-content-center gap-3 mt-4">
                                <button onclick="window.print()" class="btn btn-outline-primary">
                                    <i class="bi bi-printer me-2"></i>Cetak
                                </button>
                                <button onclick="screenshotPage()" class="btn btn-outline-success">
                                    <i class="bi bi-download me-2"></i>Simpan
                                </button>
                                <a href="{{ route('registration.check') }}" class="btn btn-secondary">
                                    <i class="bi bi-arrow-left me-2"></i>Kembali
                                </a>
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
    document.addEventListener('DOMContentLoaded', function() {
        const qrData = {
            code: "{{ $pendaftaran->kode_pendaftaran }}",
            name: "{{ $pendaftaran->peserta->nama_lengkap }}",
            event: "{{ $pendaftaran->event->judul }}",
            date: "{{ $pendaftaran->event->tanggal_waktu->format('Y-m-d H:i') }}"
        };

        const qrText = JSON.stringify(qrData);

        QRCode.toDataURL(qrText, { width: 200, margin: 2 }, function(err, url) {
            if (err) return console.error('QRCode error:', err);
            document.getElementById('qrcode').src = url;
        });
    });

    // Screenshot function
    function screenshotPage() {
        html2canvas(document.querySelector('.card')).then(canvas => {
            const link = document.createElement('a');
            link.download = 'tiket-{{ $pendaftaran->kode_pendaftaran }}.png';
            link.href = canvas.toDataURL();
            link.click();
        });
    }

    // Print optimization
    window.addEventListener('beforeprint', function() {
        document.querySelector('.btn-group').style.display = 'none';
    });

    window.addEventListener('afterprint', function() {
        document.querySelector('.btn-group').style.display = 'flex';
    });
</script>

<!-- HTML2Canvas for screenshot -->
<script src="https://html2canvas.hertzen.com/dist/html2canvas.min.js"></script>
@endpush
