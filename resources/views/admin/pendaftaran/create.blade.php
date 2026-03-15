@extends('admin.layouts.template')

@section('title', 'Tambah Pendaftaran')
@section('page-title', 'Tambah Pendaftaran Baru')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="bi bi-person-plus me-2"></i>Form Pendaftaran Manual
                </h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.pendaftaran.store') }}" method="POST">
                    @csrf

                    <div class="row">
                        <!-- Pilih Event -->
                        <div class="col-md-6 mb-3">
                            <label for="event_id" class="form-label">
                                Event <span class="text-danger">*</span>
                            </label>
                            <select class="form-select @error('event_id') is-invalid @enderror"
                                    id="event_id" name="event_id" required>
                                <option value="">Pilih Event</option>
                                @foreach($events as $event)
                                    <option value="{{ $event->id }}"
                                            {{ old('event_id') == $event->id ? 'selected' : '' }}
                                            data-kapasitas="{{ $event->kapasitas }}"
                                            data-terisi="{{ $event->kapasitas - $event->kuota_tersedia }}">
                                        {{ $event->judul }}
                                        ({{ $event->tanggal_waktu->format('d/m/Y') }})
                                    </option>
                                @endforeach
                            </select>
                            @error('event_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted" id="event-info"></small>
                        </div>

                        <!-- Pilih Peserta -->
                        <div class="col-md-6 mb-3">
                            <label for="peserta_id" class="form-label">
                                Peserta <span class="text-danger">*</span>
                            </label>
                            <select class="form-select @error('peserta_id') is-invalid @enderror"
                                    id="peserta_id" name="peserta_id" required>
                                <option value="">Pilih Peserta</option>
                                @foreach($peserta as $p)
                                    <option value="{{ $p->id }}" {{ old('peserta_id') == $p->id ? 'selected' : '' }}>
                                        {{ $p->nama_lengkap }} - {{ $p->email }}
                                    </option>
                                @endforeach
                            </select>
                            @error('peserta_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Pilih peserta yang sudah terdaftar</small>
                        </div>

                        <!-- Catatan -->
                        <div class="col-md-12 mb-3">
                            <label for="catatan" class="form-label">Catatan</label>
                            <textarea class="form-control @error('catatan') is-invalid @enderror"
                                      id="catatan" name="catatan" rows="3">{{ old('catatan') }}</textarea>
                            @error('catatan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Catatan tambahan tentang pendaftaran ini</small>
                        </div>

                        <div class="col-md-12 mb-3">
                            <div class="alert alert-info">
                                <h6><i class="bi bi-lightbulb me-2"></i>Tips:</h6>
                                <p class="mb-0">
                                    Peserta tidak ada di list?
                                    <a href="{{ route('admin.peserta.create') }}" class="alert-link">
                                        Tambah Peserta Baru
                                    </a>
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('admin.pendaftaran.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left me-2"></i>Kembali
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle me-2"></i>Simpan Pendaftaran
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="card-title mb-0">
                    <i class="bi bi-info-circle me-2"></i>Informasi Event
                </h6>
            </div>
            <div class="card-body">
                <div id="event-details" class="text-center py-3">
                    <i class="bi bi-calendar-event display-6 text-muted mb-3"></i>
                    <p class="text-muted">Pilih event untuk melihat detail</p>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h6 class="card-title mb-0">
                    <i class="bi bi-person-badge me-2"></i>Statistik
                </h6>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-6 mb-3">
                        <div class="p-3 bg-light rounded">
                            <h4 class="mb-0 text-primary">{{ App\Models\Pendaftaran::count() }}</h4>
                            <small>Total Pendaftaran</small>
                        </div>
                    </div>
                    <div class="col-6 mb-3">
                        <div class="p-3 bg-light rounded">
                            <h4 class="mb-0 text-warning">{{ App\Models\Pendaftaran::where('status', 'menunggu')->count() }}</h4>
                            <small>Menunggu</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.getElementById('event_id').addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        const kapasitas = selectedOption.getAttribute('data-kapasitas');
        const terisi = selectedOption.getAttribute('data-terisi');
        const tersisa = kapasitas - terisi;

        if (kapasitas && terisi) {
            document.getElementById('event-info').innerHTML =
                `Kapasitas: ${terisi}/${kapasitas} (Tersisa: ${tersisa})`;
            const eventDetails = document.getElementById('event-details');
            eventDetails.innerHTML = `
                <h6 class="mb-2">${selectedOption.text}</h6>
                <div class="progress mb-2" style="height: 20px;">
                    <div class="progress-bar" role="progressbar"
                         style="width: ${(terisi/kapasitas)*100}%"
                         aria-valuenow="${terisi}" aria-valuemin="0" aria-valuemax="${kapasitas}">
                        ${terisi}/${kapasitas}
                    </div>
                </div>
                <small class="text-muted">Tersisa ${tersisa} kursi</small>
            `;
        } else {
            document.getElementById('event-info').innerHTML = '';
            document.getElementById('event-details').innerHTML = `
                <i class="bi bi-calendar-event display-6 text-muted mb-3"></i>
                <p class="text-muted">Pilih event untuk melihat detail</p>
            `;
        }
    });
</script>
@endpush
