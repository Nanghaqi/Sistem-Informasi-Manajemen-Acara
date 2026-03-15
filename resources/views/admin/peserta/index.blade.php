@extends('admin.layouts.template')

@section('title', 'Manajemen Peserta')
@section('page-title', 'Daftar Peserta')

@section('content')
<div class="w-full px-6 py-6 mx-auto font-sans">

    <!-- CARD WRAPPER -->
   <div class="flex flex-wrap -mx-3">
        <div class="flex-none w-full max-w-full px-3">
            <div class="relative flex flex-col min-w-0 mb-6 break-words bg-white border-0 shadow-xl dark:bg-slate-850 dark:shadow-dark-xl rounded-2xl bg-clip-border">

      <div class="p-6 pb-0 mb-0 border-b-0 border-b-solid rounded-t-2xl border-b-transparent flex justify-between items-center">
                    <h6 class="dark:text-white">Data Peserta</h6>
                    <a href="{{ route('admin.peserta.create') }}"
                       class="btn-primary-admin">
                        <i class="fas fa-plus mr-2"></i> Tambah Peserta
                    </a>
                </div>
        <div class="overflow-x-auto">
            <table class="w-full mb-4 text-sm text-left border-collapse text-slate-600 dark:text-white/80">
                <thead>
                    <tr class="bg-slate-100 dark:bg-slate-700/50 text-slate-700 dark:text-white text-xs uppercase">
                        <th class="px-6 py-3">No</th>
                        <th class="px-6 py-3">Nama Lengkap</th>
                        <th class="px-6 py-3">Email</th>
                        <th class="px-6 py-3">Telepon</th>
                        <th class="px-6 py-3">Institusi</th>
                        <th class="px-6 py-3">Jumlah Event</th>
                        <th class="px-6 py-3 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($peserta as $item)
                    <tr class="border-b border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-700/50">
                        <td class="px-6 py-3">
                            {{ $loop->iteration + (($peserta->currentPage() - 1) * $peserta->perPage()) }}
                        </td>

                        <td class="px-6 py-3">
                            <strong class="text-slate-700 dark:text-white">{{ $item->nama_lengkap }}</strong>
                            @if($item->jabatan)
                            <div class="text-xs text-slate-500 dark:text-white/60">{{ $item->jabatan }}</div>
                            @endif
                        </td>

                        <td class="px-6 py-3">{{ $item->email }}</td>
                        <td class="px-6 py-3">{{ $item->nomor_telepon }}</td>
                        <td class="px-6 py-3">{{ $item->institusi ?? '-' }}</td>

                        <td class="px-6 py-3">
                            <span class="px-2 py-1 bg-blue-500 text-white text-xs rounded">
                                {{ $item->pendaftaran_count }} Event
                            </span>
                        </td>

                        <td class="px-6 py-3 text-sm dark:text-white">
                                        <div class="flex justify-center space-x-3">

                                            {{-- DETAIL --}}
                                            <a href="{{ route('admin.peserta.show', $item->id) }}"
                                               class="relative px-4 py-2.5 font-bold text-transparent bg-gradient-to-tl from-blue-500 to-violet-500 bg-clip-text">
                                                <i class="fas fa-eye"></i>
                                            </a>

                                            {{-- EDIT --}}
                                            <a href="{{ route('admin.peserta.edit', $item->id) }}"
                                              class="relative z-10 inline-block px-4 py-2.5 mb-0 font-bold text-center text-transparent align-middle transition-all border-0 rounded-lg shadow-none cursor-pointer leading-normal text-sm ease-in bg-gradient-to-tl from-green-600 to-green-600 hover:-translate-y-px active:opacity-85 bg-x-25 bg-clip-text">
                                                <i class="fas fa-edit"></i>
                                            </a>

                                            {{-- DELETE --}}
                                            <button onclick="confirmDelete('delete-form-{{ $item->id }}')"
                                                class="relative px-4 py-2.5 font-bold text-transparent bg-gradient-to-tl from-red-600 to-orange-600 bg-clip-text">
                                                <i class="fas fa-trash"></i>
                                            </button>

                                            <form id="delete-form-{{ $item->id }}"
                                                  action="{{ route('admin.peserta.destroy', $item->id) }}"
                                                  method="POST" class="hidden">
                                                @csrf
                                                @method('DELETE')
                                            </form>

                                        </div>
                                    </td>

                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-10 text-slate-500 dark:text-white/70">
                            <i class="fas fa-users text-5xl opacity-30 mb-3"></i>
                            <div class="text-lg">Belum ada data peserta</div>
                            <a href="{{ route('admin.peserta.create') }}"
                            class="mt-3 inline-block px-4 py-2 bg-blue-600 text-white rounded-lg">
                                <i class="fas fa-user-plus mr-2"></i> Tambah Peserta Pertama
                            </a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- PAGINATION -->
        @if($peserta->hasPages())
        <div class="mt-4">
            {{ $peserta->links() }}
        </div>
        @endif

    </div>
</div>
@endsection
