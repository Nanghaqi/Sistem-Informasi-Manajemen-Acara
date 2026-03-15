@extends('frontend.layouts.app')

@section('title', 'Cek Status Pendaftaran')

@section('content')
    <section class="py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-6">
                    <div class="card">
                        <div class="card-header bg-primary text-white">
                            <h5 class="card-title mb-0">
                                <i class="bi bi-search me-2"></i>Cek Status Pendaftaran
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="text-center mb-4">
                                <div class="display-6 text-primary mb-3">
                                    <i class="bi bi-ticket-perforated"></i>
                                </div>
                                <h4>Masukkan Kode Pendaftaran</h4>
                                <p class="text-muted">
                                    Masukkan kode pendaftaran yang Anda terima via email
                                </p>
                            </div>

                            <form action="{{ route('registration.status') }}" method="POST">
                                @csrf

                                <div class="mb-4">
                                    <label for="kode_pendaftaran" class="form-label">
                                        Kode Pendaftaran <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" class="form-control form-control-lg text-center @error('kode_pendaftaran') is-invalid @enderror"
                                           id="kode_pendaftaran" name="kode_pendaftaran"
                                           value="{{ old('kode_pendaftaran') }}"
                                           placeholder="REG-20241210-ABC123" required>
                                    @error('kode_pendaftaran')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <button type="submit" class="btn btn-primary btn-lg w-100">
                                    <i class="bi bi-search me-2"></i>Cek Status
                                </button>
                            </form>

                            <div class="mt-4">
                                <div class="alert alert-info">
                                    <h6><i class="bi bi-info-circle me-2"></i>Tidak Punya Kode?</h6>
                                    <p class="mb-0">
                                        Hubungi panitia event atau cek email Anda untuk mendapatkan kode pendaftaran.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Status Guide -->
                    <div class="card mt-4">
                        <div class="card-body">
                            <h6><i class="bi bi-info-circle me-2"></i>Penjelasan Status</h6>
                            <div class="row mt-3">
                                <div class="col-6 mb-3">
                                    <div class="d-flex align-items-center">
                                        <span class="badge bg-warning me-2">Menunggu</span>
                                        <small>Menunggu verifikasi pembayaran</small>
                                    </div>
                                </div>
                                <div class="col-6 mb-3">
                                    <div class="d-flex align-items-center">
                                        <span class="badge bg-success me-2">Terkonfirmasi</span>
                                        <small>Pendaftaran sudah dikonfirmasi</small>
                                    </div>
                                </div>
                                <div class="col-6 mb-3">
                                    <div class="d-flex align-items-center">
                                        <span class="badge bg-info me-2">Hadir</span>
                                        <small>Sudah hadir di event</small>
                                    </div>
                                </div>
                                <div class="col-6 mb-3">
                                    <div class="d-flex align-items-center">
                                        <span class="badge bg-danger me-2">Batal</span>
                                        <small>Pendaftaran dibatalkan</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
