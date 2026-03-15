@extends('admin.layouts.template')

@section('title', 'Edit Pendaftaran')
@section('page-title', 'Edit Pendaftaran: ' . $pendaftaran->kode_pendaftaran)

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="bi bi-pencil-square me-2"></i>Form Edit Pendaftaran
                </h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.pendaftaran.update', $pendaftaran->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <!-- Kode Pendaftaran (Readonly) -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Kode Pendaftaran</label>
                            <input type="text" class="form-control"
                                   value="{{ $pendaftaran->kode_pendaftaran }}" readonly>
                            <small class="text-muted">Kode otomatis, tidak dapat diubah</small>
                        </div>

                        <!-- Status -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Status Saat Ini</label>
                            @php
                                $statusColors = [
                                    'menunggu' => 'warning',
                                    'terkonfirmasi' => 'success',
                                    'hadir' => 'info',
                                    'batal' => 'danger'
                                ];
                            @endphp
                            <div class="mt-1">
                                <span class="badge bg-{{ $statusColors[$pendaftaran->status] ?? 'secondary' }}">
                                    {{ ucfirst($pendaftaran->status) }}
                                </span>
                            </div>
                        </div>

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
                                            {{ old('event_id', $pendaftaran->event_id) == $event->id ? 'selected' : '' }}>
                                        {{ $event->judul }} ({{ $event->tanggal_waktu->format('d/m/Y') }})
                                    </option>
                                @endforeach
                            </select>
                            @error('event_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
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
                                    <option value="{{ $p->id }}"
                                            {{ old('peserta_id', $pendaftaran->peserta_id) == $p->id ? 'selected' : '' }}>
                                        {{ $p->nama_lengkap }} - {{ $p->email }}
                                    </option>
                                @endforeach
                            </select>
                            @error('peserta_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Catatan -->
                        <div class="col-md-12 mb-3">
                            <label for="catatan" class="form-label">Catatan</label>
                            <textarea class="form-control @error('catatan') is-invalid @enderror"
                                      id="catatan" name="catatan" rows="3">{{ old('catatan', $pendaftaran->catatan) }}</textarea>
                            @error('catatan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('admin.pendaftaran.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left me-2"></i>Kembali
                        </a>
                        <div>
                            <a href="{{ route('admin.pendaftaran.show', $pendaftaran->id) }}"
                               class="btn btn-info me-2">
                                <i class="bi bi-eye me-2"></i>Lihat
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save me-2"></i>Perbarui
                            </button>
                        </div>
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
                    <i class="bi bi-info-circle me-2"></i>Informasi Pendaftaran
                </h6>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <h6>Detail:</h6>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between">
                            <span>Tanggal Daftar:</span>
                            <strong>{{ $pendaftaran->created_at->format('d/m/Y H:i') }}</strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <span>Terakhir Diperbarui:</span>
                            <strong>{{ $pendaftaran->updated_at->format('d/m/Y H:i') }}</strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <span>Pembayaran:</span>
                            @if($pendaftaran->pembayaran)
                                <span class="badge bg-{{ $pendaftaran->pembayaran->status == 'terverifikasi' ? 'success' : 'warning' }}">
                                    {{ ucfirst($pendaftaran->pembayaran->status) }}
                                </span>
                            @else
                                <span class="badge bg-secondary">Belum Bayar</span>
                            @endif
                        </li>
                    </ul>
                </div>

                <div class="alert alert-warning">
                    <h6><i class="bi bi-exclamation-triangle me-2"></i>Perhatian:</h6>
                    <ul class="mb-0 ps-3">
                        <li>Perubahan event akan mempengaruhi kuota</li>
                        <li>Pastikan event tujuan masih memiliki kuota</li>
                        <li>Peserta tidak boleh terdaftar ganda di event yang sama</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
