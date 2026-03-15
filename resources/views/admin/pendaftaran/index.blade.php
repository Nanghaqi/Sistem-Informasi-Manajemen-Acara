@extends('admin.layouts.template')

@section('title', 'Manajemen Pendaftaran')
@section('page-title', 'Daftar Pendaftaran')

@section('content')
<div class="w-full px-6 py-6 mx-auto">

    <div class="flex flex-wrap -mx-3">
        <div class="flex-none w-full max-w-full px-3">

            <div class="relative flex flex-col min-w-0 mb-6 break-words bg-white border-0 shadow-xl
                        dark:bg-slate-850 dark:shadow-dark-xl rounded-2xl bg-clip-border">
                <div class="p-6 pb-0 mb-0 flex justify-between items-center">
                    <h6 class="dark:text-white">Data Pendaftaran Event</h6>

                    <div class="flex space-x-2">
                        <a href="{{ route('admin.pendaftaran.create') }}"
                           class="btn-primary-admin">
                            <i class="fas fa-plus mr-2"></i> Tambah
                        </a>
                    </div>
                </div>

               <div class="px-6 pt-4 pb-0">
                    <div class="stat-wrapper">

                            <div class="stat-card blue">
                                <div style="display:flex;justify-content:space-between;align-items:center;">
                                    <div>
                                        <h6>Total Pendaftaran</h6>
                                        <h2 style="font-size:28px;font-weight:bold;">
                                            {{ $pendaftaran->total() }}
                                        </h2>
                                    </div>
                                    <i class="fas fa-clipboard-check icon"></i>
                                </div>
                            </div>

                            <div class="stat-card yellow">
                                <div style="display:flex;justify-content:space-between;align-items:center;">
                                    <div>
                                        <h6>Menunggu</h6>
                                        <h2 style="font-size:28px;font-weight:bold;">
                                            {{ \App\Models\Pendaftaran::where('status','menunggu')->count() }}
                                        </h2>
                                    </div>
                                    <i class="fas fa-clock icon"></i>
                                </div>
                            </div>

                        </div>
                    </div>
                <div class="flex-auto px-0 pt-4 pb-2">
                    <div class="p-0 overflow-x-auto">
                        <table class="items-center w-full mb-0 align-top border-collapse dark:border-white/40 text-slate-500">
                            <thead class="align-bottom">
                                <tr>
                                    <th class="px-6 py-3 font-bold text-left uppercase text-xxs text-slate-400 opacity-70 dark:text-white">
                                        No
                                    </th>
                                    <th class="px-6 py-3 font-bold text-left uppercase text-xxs text-slate-400 opacity-70 dark:text-white">
                                        Kode
                                    </th>
                                    <th class="px-6 py-3 font-bold text-left uppercase text-xxs text-slate-400 opacity-70 dark:text-white">
                                        Event
                                    </th>
                                    <th class="px-6 py-3 font-bold text-left uppercase text-xxs text-slate-400 opacity-70 dark:text-white">
                                        Peserta
                                    </th>
                                    <th class="px-6 py-3 font-bold text-left uppercase text-xxs text-slate-400 opacity-70 dark:text-white">
                                        Status
                                    </th>
                                    <th class="px-6 py-3 font-bold text-left uppercase text-xxs text-slate-400 opacity-70 dark:text-white">
                                        Pembayaran
                                    </th>
                                    <th class="px-6 py-3 font-bold text-left uppercase text-xxs text-slate-400 opacity-70 dark:text-white">
                                        Tanggal
                                    </th>
                                    <th class="px-6 py-3 font-bold text-center uppercase text-xxs text-slate-400 opacity-70 dark:text-white">
                                        Aksi
                                    </th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($pendaftaran as $item)
                                <tr class="dark:hover:bg-slate-700">

                                    <td class="px-6 py-3 text-sm">
                                        {{ $loop->iteration + (($pendaftaran->currentPage()-1) * $pendaftaran->perPage()) }}
                                    </td>

                                    <td class="px-6 py-3 text-sm">
                                        <code class="text-blue-500">{{ $item->kode_pendaftaran }}</code>
                                    </td>

                                    <td class="px-6 py-3 text-sm">
                                        <strong>{{ $item->event->judul }}</strong><br>
                                        <span class="text-xs text-slate-400">
                                            {{ $item->event->tanggal_waktu->format('d/m/Y') }}
                                        </span>
                                    </td>

                                    <td class="px-6 py-3 text-sm">
                                        <strong>{{ $item->peserta->nama_lengkap }}</strong><br>
                                        <span class="text-xs text-slate-400">{{ $item->peserta->email }}</span>
                                    </td>
                                  @php
                                        $statusClass = [
                                            'menunggu'       => 'status-menunggu',
                                            'terkonfirmasi'  => 'status-terkonfirmasi',
                                            'hadir'          => 'status-hadir',
                                            'batal'          => 'status-batal',
                                        ];
                                    @endphp

                                    <td class="px-6 py-3 text-sm">
                                        <span class="status-badge
                                            {{ $statusClass[$item->status] ?? 'status-default' }}">
                                            {{ ucfirst($item->status) }}
                                        </span>
                                    </td>


                                    <td class="px-6 py-3 text-sm">
                                        @if($item->pembayaran)
                                            <span class="px-3 py-1 rounded text-xs text-white
                                                {{ $item->pembayaran->status=='terverifikasi' ? 'bg-green-500' : 'bg-yellow-500' }}">
                                                {{ ucfirst($item->pembayaran->status) }}
                                            </span>
                                        @else
                                            <span class="text-slate-400 text-xs">Belum Bayar</span>
                                        @endif
                                    </td>

                                    <td class="px-6 py-3 text-sm">
                                        {{ $item->created_at->format('d/m/Y H:i') }}
                                    </td>

                                    <td class="px-6 py-3 text-sm">
                                        <div class="aksi-wrapper">
                                            <a href="{{ route('admin.pendaftaran.show',$item->id) }}"
                                            class="aksi-btn view">
                                                <i class="fas fa-eye"></i>
                                            </a>

                                            <a href="{{ route('admin.pendaftaran.edit',$item->id) }}"
                                            class="aksi-btn edit">
                                                <i class="fas fa-edit"></i>
                                            </a>

                                            <button onclick="confirmDelete('delete-form-{{ $item->id }}')"
                                            class="aksi-btn delete">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>

                                        <form id="delete-form-{{ $item->id }}"
                                            action="{{ route('admin.pendaftaran.destroy',$item->id) }}"
                                            method="POST" class="hidden">
                                            @csrf
                                            @method('DELETE')
                                        </form>
                                    </td>

                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="text-center py-6 text-slate-400">
                                        Belum ada data pendaftaran
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- PAGINATION --}}
                @if($pendaftaran->hasPages())
                <div class="px-6 py-3">
                    {{ $pendaftaran->links() }}
                </div>
                @endif

            </div>
        </div>
    </div>
</div>


@endsection
