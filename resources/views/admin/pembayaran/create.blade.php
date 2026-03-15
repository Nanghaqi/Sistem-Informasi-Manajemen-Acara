@extends('admin.layouts.template')

@section('title', 'Tambah Pembayaran')
@section('page-title', 'Tambah Data Pembayaran')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="bi bi-credit-card me-2"></i>Form Tambah Pembayaran
                </h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.pembayaran.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="row">
                        <!-- Pilih Pendaftaran -->
                        <div class="col-md-12 mb-3">
                            <label for="pendaftaran_id" class="form-label">
                                Pendaftaran <span class="text-danger">*</span>
                            </label>
                            <select class="form-select @error('pendaftaran_id') is-invalid @enderror"
                                    id="pendaftaran_id" name="pendaftaran_id" required>
                                <option value="">Pilih Pendaftaran</option>
                                @foreach($pendaftaranList as $daftar)
                                    <option value="{{ $daftar->id }}"
                                            {{ old('pendaftaran_id', $pendaftaran?->id) == $daftar->id ? 'selected' : '' }}>
                                        {{ $daftar->kode_pendaftaran }} -
                                        {{ $daftar->peserta->nama_lengkap }} -
                                        {{ $daftar->event->judul }} ({{ $daftar->event->harga_format }})
                                    </option>
                                @endforeach
                            </select>
                            @error('pendaftaran_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Jumlah Bayar -->
                        <div class="col-md-6 mb-3">
                            <label for="jumlah_bayar" class="form-label">
                                Jumlah Bayar (Rp) <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" class="form-control @error('jumlah_bayar') is-invalid @enderror"
                                       id="jumlah_bayar" name="jumlah_bayar"
                                       value="{{ old('jumlah_bayar', $pendaftaran?->event->harga) }}"
                                       min="1" required>
                            </div>
                            @error('jumlah_bayar')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Metode Pembayaran -->
                        <div class="col-md-6 mb-3">
                            <label for="metode_pembayaran" class="form-label">
                                Metode Pembayaran <span class="text-danger">*</span>
                            </label>
                            <select class="form-select @error('metode_pembayaran') is-invalid @enderror"
                                    id="metode_pembayaran" name="metode_pembayaran" required>
                                <option value="">Pilih Metode</option>
                                <option value="Transfer Bank" {{ old('metode_pembayaran') == 'Transfer Bank' ? 'selected' : '' }}>Transfer Bank</option>
                                <option value="E-Wallet" {{ old('metode_pembayaran') == 'E-Wallet' ? 'selected' : '' }}>E-Wallet (OVO/Dana/GoPay)</option>
                                <option value="Tunai" {{ old('metode_pembayaran') == 'Tunai' ? 'selected' : '' }}>Tunai</option>
                                <option value="QRIS" {{ old('metode_pembayaran') == 'QRIS' ? 'selected' : '' }}>QRIS</option>
                            </select>
                            @error('metode_pembayaran')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Bukti Pembayaran -->
                        <div class="col-md-12 mb-3">
                            <label for="bukti_pembayaran" class="form-label">Bukti Pembayaran</label>
                            <input type="file" class="form-control @error('bukti_pembayaran') is-invalid @enderror"
                                   id="bukti_pembayaran" name="bukti_pembayaran" accept="image/*">
                            @error('bukti_pembayaran')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Upload foto/screenshot bukti pembayaran (max 2MB)</small>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('admin.pembayaran.pending') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left me-2"></i>Kembali
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle me-2"></i>Simpan Pembayaran
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Sidebar Info -->
    <div class="col-md-4">
        <!-- Selected Registration Info -->
        @if($pendaftaran)
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="card-title mb-0">
                    <i class="bi bi-info-circle me-2"></i>Info Pendaftaran Terpilih
                </h6>
            </div>
            <div class="card-body">
                <h6>{{ $pendaftaran->kode_pendaftaran }}</h6>
                <p class="mb-1">
                    <strong>Peserta:</strong> {{ $pendaftaran->peserta->nama_lengkap }}
                </p>
                <p class="mb-1">
                    <strong>Event:</strong> {{ $pendaftaran->event->judul }}
                </p>
                <p class="mb-1">
                    <strong>Harga Event:</strong> {{ $pendaftaran->event->harga_format }}
                </p>
                <p class="mb-0">
                    <strong>Status:</strong>
                    <span class="badge bg-{{ $pendaftaran->status == 'terkonfirmasi' ? 'success' : 'warning' }}">
                        {{ ucfirst($pendaftaran->status) }}
                    </span>
                </p>
            </div>
        </div>
        @endif

        <!-- Stats -->
        <div class="card">
            <div class="card-header">
                <h6 class="card-title mb-0">
                    <i class="bi bi-graph-up me-2"></i>Statistik Pembayaran
                </h6>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-6 mb-3">
                        <div class="p-3 bg-light rounded">
                            <h4 class="mb-0 text-warning">{{ App\Models\Pembayaran::where('status', 'menunggu')->count() }}</h4>
                            <small>Pending</small>
                        </div>
                    </div>
                    <div class="col-6 mb-3">
                        <div class="p-3 bg-light rounded">
                            <h4 class="mb-0 text-success">{{ App\Models\Pembayaran::where('status', 'terverifikasi')->count() }}</h4>
                            <small>Verified</small>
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
    document.getElementById('pendaftaran_id').addEventListener('change', function() {
        const selectedId = this.value;
        if (selectedId) {
            document.getElementById('jumlah_bayar').value = '';
        }
    });
</script>
@endpush
