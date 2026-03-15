@extends('admin.layouts.app')

@section('title', 'Tambah Peserta')
@section('page-title', 'Tambah Peserta Baru')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="bi bi-person-plus me-2"></i>Form Tambah Peserta
                </h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.peserta.store') }}" method="POST">
                    @csrf

                    <div class="row">
                        <!-- Nama Lengkap -->
                        <div class="col-md-6 mb-3">
                            <label for="nama_lengkap" class="form-label">
                                Nama Lengkap <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control @error('nama_lengkap') is-invalid @enderror"
                                   id="nama_lengkap" name="nama_lengkap"
                                   value="{{ old('nama_lengkap') }}"
                                   placeholder="Masukkan nama lengkap" required>
                            @error('nama_lengkap')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Email -->
                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label">
                                Email <span class="text-danger">*</span>
                            </label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror"
                                   id="email" name="email"
                                   value="{{ old('email') }}"
                                   placeholder="contoh@email.com" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Nomor Telepon -->
                        <div class="col-md-6 mb-3">
                            <label for="nomor_telepon" class="form-label">
                                Nomor Telepon <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control @error('nomor_telepon') is-invalid @enderror"
                                   id="nomor_telepon" name="nomor_telepon"
                                   value="{{ old('nomor_telepon') }}"
                                   placeholder="08xxxxxxxxxx" required>
                            @error('nomor_telepon')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Institusi -->
                        <div class="col-md-6 mb-3">
                            <label for="institusi" class="form-label">Institusi/Perusahaan</label>
                            <input type="text" class="form-control @error('institusi') is-invalid @enderror"
                                   id="institusi" name="institusi"
                                   value="{{ old('institusi') }}"
                                   placeholder="Nama institusi atau perusahaan">
                            @error('institusi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Jabatan -->
                        <div class="col-md-6 mb-3">
                            <label for="jabatan" class="form-label">Jabatan</label>
                            <input type="text" class="form-control @error('jabatan') is-invalid @enderror"
                                   id="jabatan" name="jabatan"
                                   value="{{ old('jabatan') }}"
                                   placeholder="Posisi/jabatan">
                            @error('jabatan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Alamat -->
                        <div class="col-md-12 mb-3">
                            <label for="alamat" class="form-label">Alamat</label>
                            <textarea class="form-control @error('alamat') is-invalid @enderror"
                                      id="alamat" name="alamat" rows="3">{{ old('alamat') }}</textarea>
                            @error('alamat')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Event (Opsional) -->
                        <div class="col-md-12 mb-3">
                            <label for="event_id" class="form-label">Daftarkan ke Event (Opsional)</label>
                            <select class="form-select @error('event_id') is-invalid @enderror"
                                    id="event_id" name="event_id">
                                <option value="">Pilih Event (kosongkan jika tidak ingin mendaftar sekarang)</option>
                                @foreach($events as $event)
                                    <option value="{{ $event->id }}" {{ old('event_id') == $event->id ? 'selected' : '' }}>
                                        {{ $event->judul }} - {{ $event->tanggal_waktu->format('d/m/Y') }}
                                        (Kuota: {{ $event->kuota_tersedia }}/{{ $event->kapasitas }})
                                    </option>
                                @endforeach
                            </select>
                            @error('event_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Peserta akan langsung didaftarkan ke event yang dipilih</small>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('admin.peserta.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left me-2"></i>Kembali
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-2"></i>Simpan Peserta
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Sidebar Info -->
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h6 class="card-title mb-0">
                    <i class="bi bi-info-circle me-2"></i>Informasi
                </h6>
            </div>
            <div class="card-body">
                <div class="alert alert-info">
                    <h6><i class="bi bi-lightbulb me-2"></i>Tips:</h6>
                    <ul class="mb-0 ps-3">
                        <li>Email harus unik untuk setiap peserta</li>
                        <li>Data peserta dapat digunakan untuk multiple event</li>
                        <li>Jika daftar ke event, status akan otomatis "terkonfirmasi"</li>
                        <li>Peserta dapat dihubungi untuk event lainnya</li>
                    </ul>
                </div>

                <div class="mt-3">
                    <h6>Statistik Peserta:</h6>
                    <div class="row text-center">
                        <div class="col-6">
                            <div class="p-3 bg-light rounded">
                                <h4 class="mb-0 text-primary">{{ App\Models\Peserta::count() }}</h4>
                                <small>Total Peserta</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-3 bg-light rounded">
                                <h4 class="mb-0 text-success">{{ App\Models\Peserta::has('pendaftaran')->count() }}</h4>
                                <small>Pernah Ikut Event</small>
                            </div>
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
    // Format nomor telepon
    document.getElementById('nomor_telepon').addEventListener('input', function(e) {
        this.value = this.value.replace(/[^0-9]/g, '');
    });
</script>
@endpush
