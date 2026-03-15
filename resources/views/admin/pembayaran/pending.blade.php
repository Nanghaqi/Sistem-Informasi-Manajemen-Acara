@extends('admin.layouts.template')

@section('title', 'Pembayaran Pending')
@section('page-title', 'Pembayaran Menunggu Verifikasi')

@section('content')
<div class="w-full px-6 py-6 mx-auto">

    <div class="flex flex-wrap -mx-3">
        <div class="flex-none w-full max-w-full px-3">

            <div class="relative flex flex-col min-w-0 mb-6 break-words bg-white border-0 shadow-xl
                        dark:bg-slate-850 dark:shadow-dark-xl rounded-2xl bg-clip-border">

                {{-- HEADER --}}
                <div class="p-6 pb-0 mb-0 flex justify-between items-center">
                    <h6 class="dark:text-white flex items-center">
                        <i class="fas fa-clock mr-2"></i>
                        Pembayaran Menunggu Verifikasi
                    </h6>

                    <span class="status-badge status-menunggu">
                        {{ $pembayaran->total() }} Pending
                    </span>
                </div>

                {{-- STAT --}}
                <div class="px-6 pt-4 pb-0">
                    <div class="stat-wrapper">

                        <div class="stat-card yellow">
                            <div style="display:flex;justify-content:space-between;align-items:center;">
                                <div>
                                    <h6>Pending</h6>
                                    <h2 style="font-size:28px;font-weight:bold;">
                                        {{ $pembayaran->total() }}
                                    </h2>
                                </div>
                                <i class="fas fa-clock icon"></i>
                            </div>
                        </div>

                    </div>
                </div>

                {{-- TABLE --}}
                <div class="flex-auto px-0 pt-4 pb-2">
                    <div class="p-0 overflow-x-auto">

                        <table class="items-center w-full mb-0 align-top border-collapse dark:border-white/40 text-slate-500">
                            <thead class="align-bottom">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xxs font-bold uppercase text-slate-400 dark:text-white">No</th>
                                    <th class="px-6 py-3 text-left text-xxs font-bold uppercase text-slate-400 dark:text-white">Kode</th>
                                    <th class="px-6 py-3 text-left text-xxs font-bold uppercase text-slate-400 dark:text-white">Event</th>
                                    <th class="px-6 py-3 text-left text-xxs font-bold uppercase text-slate-400 dark:text-white">Peserta</th>
                                    <th class="px-6 py-3 text-left text-xxs font-bold uppercase text-slate-400 dark:text-white">Jumlah</th>
                                    <th class="px-6 py-3 text-left text-xxs font-bold uppercase text-slate-400 dark:text-white">Metode</th>
                                    <th class="px-6 py-3 text-left text-xxs font-bold uppercase text-slate-400 dark:text-white">Bukti</th>
                                    <th class="px-6 py-3 text-left text-xxs font-bold uppercase text-slate-400 dark:text-white">Tanggal</th>
                                    <th class="px-6 py-3 text-center text-xxs font-bold uppercase text-slate-400 dark:text-white">Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($pembayaran as $item)
                                <tr class="dark:hover:bg-slate-700">

                                    <td class="px-6 py-3 text-sm">
                                        {{ $loop->iteration + (($pembayaran->currentPage()-1) * $pembayaran->perPage()) }}
                                    </td>

                                    <td class="px-6 py-3 text-sm">
                                        <code class="text-blue-500">
                                            {{ $item->pendaftaran->kode_pendaftaran }}
                                        </code>
                                    </td>

                                    <td class="px-6 py-3 text-sm">
                                        <strong>{{ $item->pendaftaran->event->judul }}</strong><br>
                                        <span class="text-xs text-slate-400">
                                            {{ $item->pendaftaran->event->tanggal_waktu->format('d/m/Y') }}
                                        </span>
                                    </td>

                                    <td class="px-6 py-3 text-sm">
                                        <strong>{{ $item->pendaftaran->peserta->nama_lengkap }}</strong><br>
                                        <span class="text-xs text-slate-400">
                                            {{ $item->pendaftaran->peserta->email }}
                                        </span>
                                    </td>

                                    <td class="px-6 py-3 text-sm font-semibold text-blue-500">
                                        {{ $item->jumlah_bayar_format }}
                                    </td>

                                    <td class="px-6 py-3 text-sm">
                                        {{ $item->metode_pembayaran }}
                                    </td>

                                    <td class="px-6 py-3 text-sm">
                                        @if($item->bukti_pembayaran)
                                            <a href="{{ asset('storage/'.$item->bukti_pembayaran) }}"
                                               target="_blank"
                                               class="aksi-btn view">
                                                <i class="fas fa-image"></i>
                                            </a>
                                        @else
                                            <span class="text-xs text-slate-400">Tidak ada</span>
                                        @endif
                                    </td>

                                    <td class="px-6 py-3 text-sm">
                                        {{ $item->created_at->format('d/m/Y H:i') }}
                                    </td>

                                    <td class="px-6 py-3 text-sm">
                                        <div class="aksi-wrapper">

                                            <a href="{{ route('admin.pembayaran.show',$item->id) }}"
                                               class="aksi-btn view">
                                                <i class="fas fa-eye"></i>
                                            </a>

                                            <form action="{{ route('admin.pembayaran.verify',$item->id) }}"
                                                  method="POST">
                                                @csrf
                                                @method('PUT')
                                                <button class="aksi-btn edit"
                                                        onclick="return confirm('Verifikasi pembayaran ini?')">
                                                    <i class="fas fa-check"></i>
                                                </button>
                                            </form>

                                            <button class="aksi-btn delete"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#rejectModal{{ $item->id }}">
                                                <i class="fas fa-times"></i>
                                            </button>

                                        </div>
                                    </td>
                                </tr>

                                {{-- MODAL REJECT --}}
                                <div class="modal fade" id="rejectModal{{ $item->id }}" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <form action="{{ route('admin.pembayaran.reject',$item->id) }}" method="POST">
                                                @csrf
                                                @method('PUT')

                                                <div class="modal-header">
                                                    <h5 class="modal-title">Tolak Pembayaran</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>

                                                <div class="modal-body">
                                                    <textarea name="alasan" class="form-control"
                                                              rows="3" placeholder="Alasan penolakan" required></textarea>
                                                </div>

                                                <div class="modal-footer">
                                                    <button type="submit" class="btn btn-danger">Tolak</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>

                                @empty
                                <tr>
                                    <td colspan="9" class="text-center py-6 text-slate-400">
                                        Tidak ada pembayaran pending
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>

                    </div>
                </div>

                {{-- PAGINATION --}}
                @if($pembayaran->hasPages())
                <div class="px-6 py-3">
                    {{ $pembayaran->links() }}
                </div>
                @endif

            </div>
        </div>
    </div>
</div>
@endsection
