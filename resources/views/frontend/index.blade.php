@extends('frontend.layouts.app')

@section('title', 'Home - Event Management System')

@section('content')
    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1>Temukan Event Terbaik untuk Pengembangan Diri</h1>
                    <p class="mb-4">Daftar event seminar, workshop, dan webinar dari berbagai kategori. Tingkatkan skill dan perluas jaringan Anda.</p>
                    <a href="{{ route('events.index') }}" class="btn btn-light btn-lg">
                        <i class="bi bi-calendar3 me-2"></i>Jelajahi Event
                    </a>
                </div>

            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="py-5">
        <div class="container">
            <div class="row text-center">
                <div class="col-md-3 mb-4">
                    <div class="p-4 rounded bg-white shadow">
                        <h2 class="text-primary mb-0">{{ $totalEvents }}</h2>
                        <p class="text-muted mb-0">Total Event</p>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="p-4 rounded bg-white shadow">
                        <h2 class="text-success mb-0">{{ $totalParticipants }}</h2>
                        <p class="text-muted mb-0">Total Peserta</p>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="p-4 rounded bg-white shadow">
                        <h2 class="text-warning mb-0">{{ $categories->count() }}</h2>
                        <p class="text-muted mb-0">Kategori</p>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="p-4 rounded bg-white shadow">
                        <h2 class="text-info mb-0">{{ $freeEvents->count() }}</h2>
                        <p class="text-muted mb-0">Event Gratis</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Upcoming Events -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Event Mendatang</h2>
                <a href="{{ route('events.index') }}" class="btn btn-outline-primary">
                    Lihat Semua <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>

            <div class="row">
                @forelse($upcomingEvents as $event)
                <div class="col-md-4 mb-4">
                    <div class="card event-card">
                      @if($event->gambar)
                            <img src="{{ asset('uploads/event/' . $event->gambar) }}" class="card-img-top" alt="{{ $event->judul }}">
                        @else
                            <img src="{{ asset('uploads/event/default.png') }}" class="card-img-top" alt="Tidak ada gambar">

                        <div class="card-img-top bg-secondary d-flex align-items-center justify-content-center" style="height: 200px;">
                            <i class="bi bi-calendar-event text-white display-4"></i>
                        </div>
                        @endif
                        <div class="card-body">
                            <span class="badge bg-primary mb-2">{{ $event->kategori->nama_kategori }}</span>
                            <h5 class="card-title">{{ $event->judul }}</h5>
                            <p class="card-text text-muted">{{ Str::limit($event->deskripsi, 100) }}</p>

                            <div class="mb-3">
                                <small class="text-muted d-block">
                                    <i class="bi bi-calendar3 me-1"></i>
                                    {{ $event->tanggal_waktu->format('d F Y') }}
                                </small>
                                <small class="text-muted d-block">
                                    <i class="bi bi-clock me-1"></i>
                                    {{ $event->tanggal_waktu->format('H:i') }} WIB
                                </small>
                                <small class="text-muted d-block">
                                    <i class="bi bi-geo-alt me-1"></i>
                                    {{ $event->lokasi }}
                                </small>
                            </div>

                            <div class="d-flex justify-content-between align-items-center">
                                <span class="event-price {{ $event->harga == 0 ? 'event-free' : '' }}">
                                    {{ $event->harga == 0 ? 'GRATIS' : $event->harga_format }}
                                </span>
                                <a href="{{ route('events.show', $event->id) }}" class="btn btn-primary btn-sm">
                                    Detail
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12">
                    <div class="text-center py-5">
                        <i class="bi bi-calendar-x display-4 text-muted mb-3"></i>
                        <h5 class="text-muted">Belum ada event mendatang</h5>
                    </div>
                </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Categories -->
    <section class="py-5">
        <div class="container">
            <h2 class="text-center mb-5">Kategori Event</h2>

            <div class="row">
                @forelse($categories as $category)
                <div class="col-md-4 col-lg-2 mb-4">
                    <a href="{{ route('events.index', ['kategori' => $category->slug]) }}"
                       class="text-decoration-none">
                        <div class="card text-center p-4 hover-lift">
                            <div class="display-6 text-primary mb-3">
                                <i class="bi bi-tags"></i>
                            </div>
                            <h6 class="mb-0">{{ $category->nama_kategori }}</h6>
                            <small class="text-muted">{{ $category->events->count() }} event</small>
                        </div>
                    </a>
                </div>
                @empty
                <div class="col-12">
                    <div class="text-center py-5">
                        <i class="bi bi-tags display-4 text-muted mb-3"></i>
                        <h5 class="text-muted">Belum ada kategori</h5>
                    </div>
                </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Free Events -->
    <section class="py-5 bg-light">
        <div class="container">
            <h2 class="mb-4">Event Gratis</h2>

            <div class="row">
                @forelse($freeEvents as $event)
                <div class="col-md-4 mb-4">
                    <div class="card event-card">
                        <div class="card-body">
                            <span class="badge bg-success mb-2">GRATIS</span>
                            <h5 class="card-title">{{ $event->judul }}</h5>
                            <p class="card-text text-muted">{{ Str::limit($event->deskripsi, 80) }}</p>

                            <div class="mb-3">
                                <small class="text-muted d-block">
                                    <i class="bi bi-calendar3 me-1"></i>
                                    {{ $event->tanggal_waktu->format('d F Y') }}
                                </small>
                                <small class="text-muted d-block">
                                    {{ $event->lokasi }}
                                </small>
                            </div>

                            <div class="d-flex justify-content-between align-items-center">
                                <span class="badge bg-info">
                                    Kuota: {{ $event->kuota_tersedia }}/{{ $event->kapasitas }}
                                </span>
                                <a href="{{ route('events.show', $event->id) }}" class="btn btn-outline-primary btn-sm">
                                    Daftar Sekarang
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12">
                    <div class="text-center py-5">
                        <i class="bi bi-gift display-4 text-muted mb-3"></i>
                        <h5 class="text-muted">Belum ada event gratis</h5>
                    </div>
                </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <h3>Siap untuk bergabung dengan event menarik?</h3>
                    <p class="mb-0">Temukan event yang sesuai dengan minat dan kebutuhan Anda.</p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a href="{{ route('events.index') }}" class="btn btn-primary btn-lg">
                        <i class="bi bi-search me-2"></i>Cari Event
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
