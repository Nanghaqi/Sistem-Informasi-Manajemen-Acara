@extends('admin.layouts.template')

@section('title', 'Detail Peserta')
@section('page-title', 'Detail Peserta: ' . $peserta->nama_lengkap)

@section('content')
<div class="row">
    <div class="col-md-4">
        <!-- Info Card -->
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="card-title mb-0">
                    <i class="bi bi-person-circle me-2"></i>Informasi Peserta
                </h6>
            </div>
            <div class="card-body">
                <div class="text-center mb-4">
                    <div class="display-6 text-primary mb-2">
                        <i class="bi bi-person-badge"></i>
                    </div>
                    <h4>{{ $peserta->nama_lengkap }}</h4>
                    <p class="text-muted mb-0">{{ $peserta->email }}</p>
                </div>

                <div class="mb-3">
                    <h6>Kontak:</h6>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between">
                            <span><i class="bi bi-telephone me-2"></i>Telepon</span>
                            <strong>{{ $peserta->nomor_telepon }}</strong>
                        </li>
                        @if($peserta->institusi)
                        <li class="list-group-item d-flex justify-content-between">
                            <span><i class="bi bi-building me-2"></i>Institusi</span>
                            <strong>{{ $peserta->institusi }}</strong>
                        </li>
                        @endif
                        @if($peserta->jabatan)
                        <li class="list-group-item d-flex justify-content-between">
                            <span><i class="bi bi-briefcase me-2"></i>Jabatan</span>
                            <strong>{{ $peserta->jabatan }}</strong>
                        </li>
                        @endif
                        @if($peserta->alamat)
                        <li class="list-group-item">
                            <span><i class="bi bi-geo-alt me-2"></i>Alamat</span>
                            <p class="mt-1 mb-0">{{ $peserta->alamat }}</p>
                        </li>
                        @endif
                    </ul>
                </div>

                <!-- Stats -->
                <div class="row text-center mb-3">
                    <div class="col-6">
                        <div class="p-3 bg-primary bg-opacity-10 rounded">
                            <h4 class="mb-0 text-primary">{{ $peserta->pendaftaran->count() }}</h4>
                            <small>Total Event</small>
                        </div>
                    </div>
                    <div class="col-6">
                        @php
                            $confirmed = $peserta->pendaftaran->where('status', 'terkonfirmasi')->count();
                        @endphp
                        <div class="p-3 bg-success bg-opacity-10 rounded">
                            <h4 class="mb-0 text-success">{{ $confirmed }}</h4>
                            <small>Terkonfirmasi</small>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="d-grid gap-2">
                    <a href="{{ route('admin.peserta.edit', $peserta->id) }}" class="btn btn-warning">
                        <i class="bi bi-pencil-square me-2"></i>Edit Data
                    </a>
                    <a href="{{ route('admin.peserta.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left me-2"></i>Kembali ke Daftar
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <!-- History Table -->
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h6 class="card-title mb-0">
                        <i class="bi bi-calendar-event me-2"></i>Riwayat Pendaftaran
                    </h6>
                    <span class="badge bg-primary">
                        {{ $pendaftaran->total() }} Event
                    </span>
                </div>
            </div>
            <div class="card-body">
                @if($pendaftaran->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Event</th>
                                <th>Tanggal Event</th>
                                <th>Status</th>
                                <th>Tanggal Daftar</th>
                                <th>Pembayaran</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pendaftaran as $daftar)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    <strong>{{ $daftar->event->judul }}</strong>
                                    <br><small class="text-muted">{{ $daftar->event->lokasi }}</small>
                                </td>
                                <td>{{ $daftar->event->tanggal_waktu->format('d/m/Y H:i') }}</td>
                                <td>
                                    @php
                                        $statusColors = [
                                            'menunggu' => 'warning',
                                            'terkonfirmasi' => 'success',
                                            'hadir' => 'info',
                                            'batal' => 'danger'
                                        ];
                                    @endphp
                                    <span class="badge bg-{{ $statusColors[$daftar->status] ?? 'secondary' }}">
                                        {{ ucfirst($daftar->status) }}
                                    </span>
                                </td>
                                <td>{{ $daftar->created_at->format('d/m/Y H:i') }}</td>
                                <td>
                                    @if($daftar->pembayaran)
                                        @php
                                            $paymentColors = [
                                                'menunggu' => 'warning',
                                                'terverifikasi' => 'success',
                                                'ditolak' => 'danger'
                                            ];
                                        @endphp
                                        <span class="badge bg-{{ $paymentColors[$daftar->pembayaran->status] ?? 'secondary' }}">
                                            {{ ucfirst($daftar->pembayaran->status) }}
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">-</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('admin.pendaftaran.show', $daftar->id) }}"
                                       class="btn btn-sm btn-info" title="Detail">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                @if($pendaftaran->hasPages())
                <div class="d-flex justify-content-center mt-3">
                    {{ $pendaftaran->links() }}
                </div>
                @endif
                @else
                <div class="text-center py-5">
                    <i class="bi bi-calendar-x display-4 text-muted mb-3"></i>
                    <h5 class="text-muted">Belum ada riwayat pendaftaran</h5>
                    <p class="text-muted mb-4">Peserta ini belum mendaftar ke event manapun</p>
                    <a href="{{ route('admin.pendaftaran.create') }}?peserta_id={{ $peserta->id }}"
                       class="btn btn-primary">
                        <i class="bi bi-calendar-plus me-2"></i>Daftarkan ke Event
                    </a>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
