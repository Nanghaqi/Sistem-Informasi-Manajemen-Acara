@extends('admin.layouts.app')

@section('title', 'Manajemen Peserta')
@section('page-title', 'Daftar Peserta')

@section('content')
<div class="card">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Data Peserta Event</h5>
            <a href="{{ route('admin.peserta.create') }}" class="btn btn-primary">
                <i class="fas fa-user-plus me-2"></i>Tambah Peserta
            </a>
        </div>
    </div>
    <div class="card-body">
        <!-- Search Form -->
        <div class="row mb-3">
            <div class="col-md-6">
                <form action="{{ route('admin.peserta.index') }}" method="GET">
                    <div class="input-group">
                        <input type="text" class="form-control" name="search"
                               placeholder="Cari nama atau email..." value="{{ request('search') }}">
                        <button class="btn btn-outline-secondary" type="submit">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nama Lengkap</th>
                        <th>Email</th>
                        <th>Telepon</th>
                        <th>Institusi</th>
                        <th>Jumlah Event</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($peserta as $item)
                    <tr>
                        <td>{{ $loop->iteration + (($peserta->currentPage() - 1) * $peserta->perPage()) }}</td>
                        <td>
                            <strong>{{ $item->nama_lengkap }}</strong>
                            @if($item->jabatan)
                            <br><small class="text-muted">{{ $item->jabatan }}</small>
                            @endif
                        </td>
                        <td>{{ $item->email }}</td>
                        <td>{{ $item->nomor_telepon }}</td>
                        <td>{{ $item->institusi ?? '-' }}</td>
                        <td>
                            <span class="badge bg-primary">{{ $item->pendaftaran->count() }}</span>
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('admin.peserta.show', $item->id) }}" class="btn btn-info" title="Detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('admin.peserta.edit', $item->id) }}" class="btn btn-warning" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button onclick="confirmDelete('delete-form-{{ $item->id }}')" class="btn btn-danger" title="Hapus">
                                    <i class="fas fa-trash"></i>
                                </button>
                                <form id="delete-form-{{ $item->id }}"
                                      action="{{ route('admin.peserta.destroy', $item->id) }}"
                                      method="POST" class="d-none">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center">
                            <div class="py-4">
                                <i class="fas fa-users fa-3x text-muted mb-3"></i>
                                <p class="text-muted">Belum ada data peserta</p>
                                <a href="{{ route('admin.peserta.create') }}" class="btn btn-primary">
                                    <i class="fas fa-user-plus me-2"></i>Tambah Peserta Pertama
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($peserta->hasPages())
        <div class="d-flex justify-content-center mt-3">
            {{ $peserta->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
