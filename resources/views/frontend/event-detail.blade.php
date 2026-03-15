@extends('frontend.layouts.app')

@section('title', $event->judul)

@section('content')
    <!-- Event Detail -->
    <section class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <!-- Back Button -->
                    <a href="{{ route('events.index') }}" class="btn btn-outline-secondary mb-4">
                        <i class="bi bi-arrow-left me-2"></i>Kembali ke Daftar Event
                    </a>

                    <!-- Event Image -->
                   @if($event->gambar)
                        <img src="{{ asset('uploads/event/' . $event->gambar) }}"
                            class="img-fluid rounded mb-4"
                            alt="{{ $event->judul }}"
                            style="width: 100%; height: 400px; object-fit: cover;">
                    @else
                        <img src="{{ asset('uploads/event/default.png') }}"
                            class="img-fluid rounded mb-4"
                            alt="Tidak ada gambar"
                            style="width: 100%; height: 400px; object-fit: cover;">
                    @endif

                    <!-- Event Info -->
                    <div class="d-flex align-items-center mb-4">
                        <span class="badge bg-primary me-3">{{ $event->kategori->nama_kategori }}</span>
                        @if($event->harga == 0)
                        <span class="badge bg-success">GRATIS</span>
                        @endif
                    </div>

                    <h1 class="mb-3">{{ $event->judul }}</h1>

                    <!-- Stats -->
                    <div class="row mb-4">
                        <div class="col-md-4 mb-3">
                            <div class="d-flex align-items-center">
                                <div class="bg-primary bg-opacity-10 p-3 rounded me-3">
                                    <i class="bi bi-calendar3 text-primary fs-4"></i>
                                </div>
                                <div>
                                    <small class="text-muted d-block">Tanggal</small>
                                    <strong>{{ $event->tanggal_waktu->format('d F Y') }}</strong>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="d-flex align-items-center">
                                <div class="bg-primary bg-opacity-10 p-3 rounded me-3">
                                    <i class="bi bi-clock text-primary fs-4"></i>
                                </div>
                                <div>
                                    <small class="text-muted d-block">Waktu</small>
                                    <strong>{{ $event->tanggal_waktu->format('H:i') }} WIB</strong>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="d-flex align-items-center">
                                <div class="bg-primary bg-opacity-10 p-3 rounded me-3">
                                    <i class="bi bi-geo-alt text-primary fs-4"></i>
                                </div>
                                <div>
                                    <small class="text-muted d-block">Lokasi</small>
                                    <strong>{{ $event->lokasi }}</strong>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Description -->
                    <div class="card mb-4">
                        <div class="card-body">
                            <h5 class="card-title mb-3">Deskripsi Event</h5>
                            <div class="event-description">
                                {!! nl2br(e($event->deskripsi)) !!}
                            </div>
                        </div>
                    </div>

                    <!-- Related Events -->
                    @if($relatedEvents->count() > 0)
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title mb-3">Event Terkait</h5>
                            <div class="row">
                                @foreach($relatedEvents as $related)
                                <div class="col-md-6 mb-3">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-shrink-0">
                                            @if($related->gambar)
                                            <img src="{{ asset('storage/' . $related->gambar) }}"
                                                 class="rounded"
                                                 style="width: 80px; height: 80px; object-fit: cover;">
                                            @else
                                            <div class="bg-secondary rounded d-flex align-items-center justify-content-center"
                                                 style="width: 80px; height: 80px;">
                                                <i class="bi bi-calendar-event text-white"></i>
                                            </div>
                                            @endif
                                        </div>
                                        <div class="flex-grow-1 ms-3">
                                            <h6 class="mb-1">{{ Str::limit($related->judul, 40) }}</h6>
                                            <small class="text-muted d-block">
                                                {{ $related->tanggal_waktu->format('d M Y') }}
                                            </small>
                                            <a href="{{ route('events.show', $related->id) }}" class="btn btn-sm btn-outline-primary mt-2">
                                                Lihat Detail
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    @endif
                </div>

                <!-- Sidebar -->
                <div class="col-lg-4">
                    <!-- Registration Card -->
                    <div class="card sticky-top" style="top: 20px;">
                        <div class="card-body">
                            <h5 class="card-title mb-4">Informasi Pendaftaran</h5>

                            <!-- Price -->
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="text-muted">Harga</span>
                                <span class="fs-4 fw-bold {{ $event->harga == 0 ? 'text-success' : 'text-primary' }}">
                                    {{ $event->harga == 0 ? 'GRATIS' : $event->harga_format }}
                                </span>
                            </div>

                            <!-- Capacity -->
                            <div class="mb-4">
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-muted">Kuota Tersedia</span>
                                    <span class="fw-bold">{{ $event->kuota_tersedia }}/{{ $event->kapasitas }}</span>
                                </div>
                                <div class="progress" style="height: 10px;">
                                    @php
                                        $terisi = $event->kapasitas - $event->kuota_tersedia;
                                        $percentage = ($terisi / $event->kapasitas) * 100;
                                    @endphp
                                    <div class="progress-bar" role="progressbar"style="width: {{ $percentage }}%"></div>
                                </div>
                            </div>

                            <!-- Registration Button -->
                            @if($event->kuota_tersedia > 0)
                            <a href="{{ route('registration.create', $event->id) }}"
                               class="btn btn-primary btn-lg w-100 mb-3">
                                <i class="bi bi-pencil-square me-2"></i>Daftar Sekarang
                            </a>
                            @else
                            <button class="btn btn-secondary btn-lg w-100 mb-3" disabled>
                                <i class="bi bi-x-circle me-2"></i>Kuota Penuh
                            </button>
                            @endif

                            <!-- Event Date Countdown -->
                            <div class="text-center mt-3">
                                <small class="text-muted d-block">
                                    <i class="bi bi-info-circle me-1"></i>
                                    Pendaftaran ditutup saat kuota penuh
                                </small>
                            </div>

                            <!-- Share -->
                            <hr class="my-4">
                            <div class="text-center">
                                <small class="text-muted d-block mb-2">Bagikan event ini</small>
                                <div>
                                    <button class="btn btn-outline-secondary btn-sm me-2">
                                        <i class="bi bi-facebook"></i>
                                    </button>
                                    <button class="btn btn-outline-secondary btn-sm me-2">
                                        <i class="bi bi-twitter"></i>
                                    </button>
                                    <button class="btn btn-outline-secondary btn-sm">
                                        <i class="bi bi-whatsapp"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('styles')
<style>
    .event-description {
        line-height: 1.8;
        font-size: 1.1rem;
    }

    .event-description p {
        margin-bottom: 1rem;
    }

    .sticky-top {
        z-index: 1020;
    }
</style>
@endpush
