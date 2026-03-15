@extends('frontend.layouts.app')

@section('title', 'Daftar Event')

@section('content')
    <!-- Hero -->
    <section class="py-5" style="background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%); color: white;">
        <div class="container">
            <h1 class="mb-3">Daftar Event</h1>
            <p class="mb-0">Temukan berbagai event menarik untuk pengembangan diri dan karir.</p>
        </div>
    </section>

    <!-- Search & Filter -->
    <section class="py-4 bg-light">
        <div class="container">
            <div class="row">
                <div class="col-md-8">
                    <form action="{{ route('events.index') }}" method="GET">
                        <div class="input-group">
                            <input type="text" class="form-control" name="search"
                                   placeholder="Cari event..." value="{{ request('search') }}">
                            <button class="btn btn-primary" type="submit">
                                <i class="bi bi-search"></i>
                            </button>
                        </div>
                    </form>
                </div>
                <div class="col-md-4">
                    <div class="d-flex gap-2">
                        <select class="form-select" onchange="window.location.href=this.value">
                            <option value="{{ route('events.index') }}">Semua Kategori</option>
                            @foreach($categories as $category)
                            <option value="{{ route('events.index', ['kategori' => $category->slug]) }}"
                                    {{ request('kategori') == $category->slug ? 'selected' : '' }}>
                                {{ $category->nama_kategori }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Events -->
    <section class="py-5">
        <div class="container">
            <div class="row">
                @forelse($events as $event)
                <div class="col-md-4 mb-4">
                    <div class="card event-card h-100">
                       @if($event->gambar)
    <img src="{{ asset('uploads/event/' . $event->gambar) }}"
         class="card-img-top"
         alt="{{ $event->judul }}">
@else
    <img src="{{ asset('uploads/event/default.png') }}"
         class="card-img-top"
         alt="Tidak ada gambar">
                        <div class="card-img-top bg-secondary d-flex align-items-center justify-content-center" style="height: 200px;">
                            <i class="bi bi-calendar-event text-white display-4"></i>
                        </div>
                        @endif
                        <div class="card-body d-flex flex-column">
                            <div class="mb-2">
                                <span class="badge bg-primary">{{ $event->kategori->nama_kategori }}</span>
                                @if($event->harga == 0)
                                <span class="badge bg-success">GRATIS</span>
                                @endif
                            </div>

                            <h5 class="card-title">{{ $event->judul }}</h5>
                            <p class="card-text text-muted flex-grow-1">{{ Str::limit($event->deskripsi, 100) }}</p>

                            <div class="mb-3">
                                <small class="text-muted d-block">
                                    <i class="bi bi-calendar3 me-1"></i>
                                    {{ $event->tanggal_waktu->format('d F Y, H:i') }} WIB
                                </small>
                                <small class="text-muted d-block">
                                    <i class="bi bi-geo-alt me-1"></i>
                                    {{ $event->lokasi }}
                                </small>
                                <small class="text-muted d-block">
                                    <i class="bi bi-people me-1"></i>
                                    Kuota: {{ $event->kuota_tersedia }}/{{ $event->kapasitas }}
                                </small>
                            </div>

                            <div class="d-flex justify-content-between align-items-center mt-auto">
                                <span class="event-price {{ $event->harga == 0 ? 'event-free' : '' }}">
                                    {{ $event->harga == 0 ? 'GRATIS' : $event->harga_format }}
                                </span>
                                <div>
                                    <a href="{{ route('events.show', $event->id) }}" class="btn btn-outline-primary btn-sm me-2">
                                        Detail
                                    </a>
                                    @if($event->kuota_tersedia > 0)
                                    <a href="{{ route('registration.create', $event->id) }}" class="btn btn-primary btn-sm">
                                        Daftar
                                    </a>
                                    @else
                                    <button class="btn btn-secondary btn-sm" disabled>
                                        Penuh
                                    </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12">
                    <div class="text-center py-5">
                        <i class="bi bi-calendar-x display-4 text-muted mb-3"></i>
                        <h5 class="text-muted">Tidak ada event yang ditemukan</h5>
                        <p class="text-muted">Coba gunakan kata kunci lain atau lihat kategori berbeda.</p>
                        <a href="{{ route('events.index') }}" class="btn btn-primary">
                            Lihat Semua Event
                        </a>
                    </div>
                </div>
                @endforelse
            </div>

            <!-- Pagination -->
            @if($events->hasPages())
            <div class="d-flex justify-content-center mt-4">
                {{ $events->links() }}
            </div>
            @endif
        </div>
    </section>
@endsection
