@extends('frontend.layouts.app')

@section('title', 'Pendaftaran Event')

@section('content')
    <section class="py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <!-- Progress Steps -->
                    <div class="card mb-4">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div class="text-center">
                                    <div class="step-circle active">1</div>
                                    <small>Pilih Event</small>
                                </div>
                                <div class="step-line active"></div>
                                <div class="text-center">
                                    <div class="step-circle active">2</div>
                                    <small>Isi Data</small>
                                </div>
                                <div class="step-line"></div>
                                <div class="text-center">
                                    <div class="step-circle">3</div>
                                    <small>Selesai</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Registration Form -->
                    <div class="card">
                        <div class="card-header bg-primary text-white">
                            <h5 class="card-title mb-0">
                                <i class="bi bi-person-plus me-2"></i>Form Pendaftaran
                            </h5>
                        </div>
                        <div class="card-body">
                            <!-- Event Info -->
                            <div class="alert alert-info mb-4">
                                <div class="d-flex align-items-center">
                                    <div class="flex-shrink-0">
                                        <i class="bi bi-info-circle fs-4"></i>
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <h6 class="alert-heading mb-1">{{ $event->judul }}</h6>
                                        <p class="mb-0">
                                            {{ $event->tanggal_waktu->format('d F Y, H:i') }} •
                                            {{ $event->lokasi }}
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <form action="{{ route('registration.store') }}" method="POST">
                                @csrf
                                <input type="hidden" name="event_id" value="{{ $event->id }}">

                                <div class="row">
                                    <!-- Personal Data -->
                                    <div class="col-md-6 mb-3">
                                        <label for="nama_lengkap" class="form-label">
                                            Nama Lengkap <span class="text-danger">*</span>
                                        </label>
                                        <input type="text" class="form-control @error('nama_lengkap') is-invalid @enderror"
                                               id="nama_lengkap" name="nama_lengkap"
                                               value="{{ old('nama_lengkap') }}" required>
                                        @error('nama_lengkap')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="email" class="form-label">
                                            Email <span class="text-danger">*</span>
                                        </label>
                                        <input type="email" class="form-control @error('email') is-invalid @enderror"
                                               id="email" name="email"
                                               value="{{ old('email') }}" required>
                                        @error('email')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="nomor_telepon" class="form-label">
                                            Nomor Telepon/WhatsApp <span class="text-danger">*</span>
                                        </label>
                                        <input type="text" class="form-control @error('nomor_telepon') is-invalid @enderror"
                                               id="nomor_telepon" name="nomor_telepon"
                                               value="{{ old('nomor_telepon') }}" required>
                                        @error('nomor_telepon')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="institusi" class="form-label">Institusi/Perusahaan</label>
                                        <input type="text" class="form-control @error('institusi') is-invalid @enderror"
                                               id="institusi" name="institusi"
                                               value="{{ old('institusi') }}">
                                        @error('institusi')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="jabatan" class="form-label">Jabatan/Posisi</label>
                                        <input type="text" class="form-control @error('jabatan') is-invalid @enderror"
                                               id="jabatan" name="jabatan"
                                               value="{{ old('jabatan') }}">
                                        @error('jabatan')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-12 mb-4">
                                        <label for="alamat" class="form-label">Alamat</label>
                                        <textarea class="form-control @error('alamat') is-invalid @enderror"
                                                  id="alamat" name="alamat" rows="3">{{ old('alamat') }}</textarea>
                                        @error('alamat')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Terms & Conditions -->
                                    <div class="col-md-12 mb-4">
                                        <div class="form-check">
                                            <input class="form-check-input @error('terms') is-invalid @enderror"
                                                   type="checkbox" id="terms" name="terms" required>
                                            <label class="form-check-label" for="terms">
                                                Saya menyetujui
                                                <a href="#" data-bs-toggle="modal" data-bs-target="#termsModal">
                                                    Syarat & Ketentuan
                                                </a>
                                                yang berlaku
                                            </label>
                                            @error('terms')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <!-- Action Buttons -->
                                <div class="d-flex justify-content-between">
                                    <a href="{{ route('events.show', $event->id) }}" class="btn btn-outline-secondary">
                                        <i class="bi bi-arrow-left me-2"></i>Kembali
                                    </a>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="bi bi-check-circle me-2"></i>Kirim Pendaftaran
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Event Reminder -->
                    <div class="card mt-4">
                        <div class="card-body">
                            <h6><i class="bi bi-bell me-2"></i>Informasi Penting</h6>
                            <ul class="mb-0">
                                <li>Pastikan data yang diisi sudah benar</li>
                                <li>Kode pendaftaran akan dikirim via email</li>
                                <li>Simpan kode pendaftaran untuk pengecekan status</li>
                                <li>Hubungi panitia jika ada kendala</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Terms Modal -->
    <div class="modal fade" id="termsModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Syarat & Ketentuan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <h6>1. Persyaratan Umum</h6>
                    <p>Peserta wajib mengisi data dengan benar dan lengkap.</p>

                    <h6>2. Pembayaran</h6>
                    <p>Untuk event berbayar, pembayaran harus dilakukan sesuai ketentuan.</p>

                    <h6>3. Pembatalan</h6>
                    <p>Pembatalan pendaftaran dapat dilakukan maksimal 3 hari sebelum event.</p>

                    <h6>4. Kehadiran</h6>
                    <p>Peserta wajib hadir tepat waktu sesuai jadwal yang ditentukan.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
<style>
    .step-circle {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background-color: #e9ecef;
        color: #6c757d;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        margin: 0 auto 5px;
    }

    .step-circle.active {
        background-color: var(--primary-color);
        color: white;
    }

    .step-line {
        flex-grow: 1;
        height: 2px;
        background-color: #e9ecef;
        margin: 20px 10px 0;
    }

    .step-line.active {
        background-color: var(--primary-color);
    }
</style>
@endpush

@push('scripts')
<script>
    // Format phone number
    document.getElementById('nomor_telepon').addEventListener('input', function(e) {
        this.value = this.value.replace(/[^0-9]/g, '');
    });
</script>
@endpush
