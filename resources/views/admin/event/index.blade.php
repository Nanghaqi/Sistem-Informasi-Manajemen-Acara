@extends('admin.layouts.template')

@section('title', 'Manajemen Event')
@section('page-title', 'Daftar Event')

@section('content')
<div class="w-full px-6 py-6 mx-auto">
   <div class="flex flex-wrap -mx-3">
        <div class="flex-none w-full max-w-full px-3">
            <div class="relative flex flex-col min-w-0 mb-6 break-words bg-white border-0 border-transparent border-solid shadow-xl dark:bg-slate-850 dark:shadow-dark-xl rounded-2xl bg-clip-border">
            <div class="p-6 pb-0 mb-0 border-b-0 border-b-solid rounded-t-2xl border-b-transparent flex justify-between items-center">
                <h6 class="dark:text-white">Data Event</h6>
                <a href="{{ route('admin.event.create') }}" class="btn-primary-admin">
                <i class="fas fa-plus mr-2"></i> Tambah Event
                </a>
            </div>
            <div class="flex-auto px-0 pt-0 pb-2">
                <div class="p-0 overflow-x-auto">
                <table class="items-center w-full mb-0 align-top border-collapse dark:border-white/40 text-slate-500">
                    <thead class="align-bottom">
                    <tr>
                        <th class="px-6 py-3 font-bold text-left uppercase align-middle bg-transparent border-b border-collapse dark:border-white/40 dark:text-white text-xxs tracking-none whitespace-nowrap text-slate-400 opacity-70">No</th>
                        <th class="px-6 py-3 font-bold text-left uppercase align-middle bg-transparent border-b border-collapse dark:border-white/40 dark:text-white text-xxs tracking-none whitespace-nowrap text-slate-400 opacity-70">Judul Event</th>
                        <th class="px-6 py-3 font-bold text-left uppercase align-middle bg-transparent border-b border-collapse dark:border-white/40 dark:text-white text-xxs tracking-none whitespace-nowrap text-slate-400 opacity-70">Kategori</th>
                        <th class="px-6 py-3 font-bold text-left uppercase align-middle bg-transparent border-b border-collapse dark:border-white/40 dark:text-white text-xxs tracking-none whitespace-nowrap text-slate-400 opacity-70">Tanggal</th>
                        <th class="px-6 py-3 font-bold text-left uppercase align-middle bg-transparent border-b border-collapse dark:border-white/40 dark:text-white text-xxs tracking-none whitespace-nowrap text-slate-400 opacity-70">Lokasi</th>
                        <th class="px-6 py-3 font-bold text-left uppercase align-middle bg-transparent border-b border-collapse dark:border-white/40 dark:text-white text-xxs tracking-none whitespace-nowrap text-slate-400 opacity-70">Harga</th>
                        <th class="px-6 py-3 font-bold text-left uppercase align-middle bg-transparent border-b border-collapse dark:border-white/40 dark:text-white text-xxs tracking-none whitespace-nowrap text-slate-400 opacity-70">Kuota</th>
                        <th class="px-6 py-3 font-bold text-center uppercase align-middle bg-transparent border-b border-collapse dark:border-white/40 dark:text-white text-xxs tracking-none whitespace-nowrap text-slate-400 opacity-70">
                            Aksi
                        </th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($events as $event)
                    <tr class="dark:hover:bg-slate-700">
                        <td class="px-6 py-3 text-sm leading-normal dark:text-white">
                        {{ $loop->iteration + (($events->currentPage() - 1) * $events->perPage()) }}
                        </td>
                        <td class="px-6 py-3 text-sm leading-normal dark:text-white">
                        <strong>{{ $event->judul }}</strong>
                        <br><small class="text-slate-400 dark:text-white/60">{{ Str::limit($event->deskripsi, 50) }}</small>
                        </td>
                        <td class="px-6 py-3 text-sm leading-normal dark:text-white">
                        {{ $event->kategori->nama_kategori }}
                        </td>
                        <td class="px-6 py-3 text-sm leading-normal dark:text-white">
                        {{ $event->tanggal_waktu->format('d/m/Y') }}
                        </td>
                        <td class="px-6 py-3 text-sm leading-normal dark:text-white">
                        {{ $event->lokasi }}
                        </td>
                        <td class="px-6 py-3 text-sm leading-normal dark:text-white">
                        {{ $event->harga_format }}
                        </td>
                        <td class="px-6 py-3 text-sm leading-normal dark:text-white">
                        @php
                            $terisi = $event->kapasitas - $event->kuota_tersedia;
                            $persentase = $event->kapasitas > 0 ? ($terisi / $event->kapasitas) * 100 : 0;
                            $widthClass = '';
                            if ($persentase >= 90) { $widthClass = 'w-full'; }
                            elseif ($persentase >= 75) { $widthClass = 'w-3/4'; }
                            elseif ($persentase >= 50) { $widthClass = 'w-1/2'; }
                            elseif ($persentase >= 25) { $widthClass = 'w-1/4'; }
                            else { $widthClass = 'w-0'; }
                        @endphp
                        <div class="bg-gray-200 dark:bg-gray-600 rounded-full h-3">
                            <div class="bg-green-500 h-3 {{ $widthClass }}"></div>
                        </div>
                        <small class="text-xs">{{ $terisi }}/{{ $event->kapasitas }}</small>
                        </td>
                       <td class="px-6 py-3 text-sm leading-normal dark:text-white">
                            <div class="flex justify-center space-x-3">
                                <!-- Detail Button -->
                                <a href="{{ route('admin.event.show', $event->id) }}"
                                class="relative z-10 inline-block px-4 py-2.5 mb-0 font-bold text-center text-transparent align-middle transition-all border-0 rounded-lg shadow-none cursor-pointer leading-normal text-sm ease-in bg-gradient-to-tl from-blue-500 to-violet-500 hover:-translate-y-px active:opacity-85 bg-x-25 bg-clip-text">
                                <i class="fas fa-eye"></i>
                                </a>


                                <!-- Edit Button -->
                                <a href="{{ route('admin.event.edit', $event->id) }}"
                                class="relative z-10 inline-block px-4 py-2.5 mb-0 font-bold text-center text-transparent align-middle transition-all border-0 rounded-lg shadow-none cursor-pointer leading-normal text-sm ease-in bg-gradient-to-tl from-green-600 to-green-600 hover:-translate-y-px active:opacity-85 bg-x-25 bg-clip-text">
                                <i class="far fa-edit"></i>
                                </a>

                                <!-- Delete Button -->
                                <button onclick="confirmDelete('delete-form-{{ $event->id }}')"
                                class="relative z-10 inline-block px-4 py-2.5 mb-0 font-bold text-center text-transparent align-middle transition-all border-0 rounded-lg shadow-none cursor-pointer leading-normal text-sm ease-in bg-150 bg-gradient-to-tl from-red-600 to-orange-600 hover:-translate-y-px active:opacity-85 bg-x-25 bg-clip-text">
                                <i class="far fa-trash-alt"></i>
                                </button>

                                <form id="delete-form-{{ $event->id }}" action="{{ route('admin.event.destroy', $event->id) }}" method="POST" class="hidden">
                                @csrf
                                @method('DELETE')
                                </form>
                            </div>
                        </td>

                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-6 text-slate-400 dark:text-white/60">
                        Belum ada data event
                        <br>
                        <a href="{{ route('admin.event.create') }}" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded mt-2 inline-block">
                            <i class="fas fa-plus mr-2"></i> Tambah Event Pertama
                        </a>
                        </td>
                    </tr>
                    @endforelse
                    </tbody>
                </table>
                </div>
            </div>
            @if($events->hasPages())
            <div class="px-6 py-3">
                {{ $events->links() }}
            </div>
            @endif
            </div>
        </div>
        </div>




</div>

@endsection
