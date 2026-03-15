@extends('admin.layouts.template')

@section('title', 'Manajemen Kategori')
@section('page-title', 'Daftar Kategori')

@section('content')
<div class="w-full px-6 py-6 mx-auto">

    {{-- CARD UTAMA --}}
    <div class="flex flex-wrap -mx-3">
        <div class="flex-none w-full max-w-full px-3">
            <div class="relative flex flex-col min-w-0 mb-6 break-words bg-white border-0 shadow-xl dark:bg-slate-850 dark:shadow-dark-xl rounded-2xl bg-clip-border">

                {{-- HEADER --}}
                <div class="p-6 pb-0 mb-0 border-b-0 border-b-solid rounded-t-2xl border-b-transparent flex justify-between items-center">
                    <h6 class="dark:text-white">Data Kategori Event</h6>
                  <a href="{{ route('admin.kategori.create') }}" class="btn-primary-admin">
                        <i class="fas fa-plus"></i>
                        Tambah Kategori
                    </a>

                </div>

                {{-- STAT CARD --}}
                <div class="px-6 pt-4 pb-0">
                    <div class="grid grid-cols-12 gap-4">
                        <div class="col-span-12 md:col-span-3">
                            <div class="rounded-xl p-4 text-white bg-blue-500 to-blue-700 shadow-lg">
                                <div class="flex justify-between items-center">
                                    <div>
                                        <h6 class="text-sm">Total Kategori</h6>
                                        <h2 class="text-3xl font-bold">{{ $kategori->total() }}</h2>
                                    </div>
                                    <i class="fas fa-tags text-4xl opacity-40"></i>
                                </div>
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
                                    <th class="px-6 py-3 font-bold text-left uppercase text-xxs text-slate-400 opacity-70 dark:text-white">
                                        No
                                    </th>
                                    <th class="px-6 py-3 font-bold text-left uppercase text-xxs text-slate-400 opacity-70 dark:text-white">
                                        Nama Kategori
                                    </th>
                                    <th class="px-6 py-3 font-bold text-left uppercase text-xxs text-slate-400 opacity-70 dark:text-white">
                                        Slug
                                    </th>
                                    <th class="px-6 py-3 font-bold text-left uppercase text-xxs text-slate-400 opacity-70 dark:text-white">
                                        Jumlah Event
                                    </th>
                                    <th class="px-6 py-3 font-bold text-left uppercase text-xxs text-slate-400 opacity-70 dark:text-white">
                                        Deskripsi
                                    </th>
                                    <th class="px-6 py-3 font-bold text-left uppercase text-xxs text-slate-400 opacity-70 dark:text-white">
                                        Dibuat
                                    </th>
                                    <th class="px-6 py-3 font-bold text-center uppercase text-xxs text-slate-400 opacity-70 dark:text-white">
                                        Aksi
                                    </th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($kategori as $item)
                                <tr class="dark:hover:bg-slate-700">
                                    <td class="px-6 py-3 text-sm dark:text-white">
                                        {{ $loop->iteration + (($kategori->currentPage() - 1) * $kategori->perPage()) }}
                                    </td>

                                    <td class="px-6 py-3 text-sm dark:text-white">
                                        <strong>{{ $item->nama_kategori }}</strong>
                                    </td>

                                    <td class="px-6 py-3 text-sm dark:text-white">
                                        <code>{{ $item->slug }}</code>
                                    </td>

                                    <td class="px-6 py-3 text-sm dark:text-white">
                                        <span class="bg-blue-500 to-blue-700 text-white px-3 py-1 rounded text-xs">
                                            {{ $item->events_count ?? $item->events->count() }} Event
                                        </span>
                                    </td>

                                    <td class="px-6 py-3 text-sm dark:text-white">
                                        @if($item->deskripsi)
                                            {{ Str::limit($item->deskripsi, 50) }}
                                        @else
                                            <span class="text-slate-400">-</span>
                                        @endif
                                    </td>

                                    <td class="px-6 py-3 text-sm dark:text-white">
                                        {{ $item->created_at->format('d/m/Y') }}
                                    </td>

                                    {{-- AKSI --}}
                                    <td class="px-6 py-3 text-sm dark:text-white">
                                        <div class="flex justify-center space-x-3">

                                            {{-- DETAIL --}}
                                            <a href="{{ route('admin.kategori.show', $item->id) }}"
                                               class="relative px-4 py-2.5 font-bold text-transparent bg-gradient-to-tl from-blue-500 to-violet-500 bg-clip-text">
                                                <i class="fas fa-eye"></i>
                                            </a>

                                            {{-- EDIT --}}
                                            <a href="{{ route('admin.kategori.edit', $item->id) }}"
                                              class="relative z-10 inline-block px-4 py-2.5 mb-0 font-bold text-center text-transparent align-middle transition-all border-0 rounded-lg shadow-none cursor-pointer leading-normal text-sm ease-in bg-gradient-to-tl from-green-600 to-green-600 hover:-translate-y-px active:opacity-85 bg-x-25 bg-clip-text">
                                                <i class="fas fa-edit"></i>
                                            </a>

                                            {{-- DELETE --}}
                                            <button onclick="confirmDelete('delete-form-{{ $item->id }}')"
                                                class="relative px-4 py-2.5 font-bold text-transparent bg-gradient-to-tl from-red-600 to-orange-600 bg-clip-text">
                                                <i class="fas fa-trash"></i>
                                            </button>

                                            <form id="delete-form-{{ $item->id }}"
                                                  action="{{ route('admin.kategori.destroy', $item->id) }}"
                                                  method="POST" class="hidden">
                                                @csrf
                                                @method('DELETE')
                                            </form>

                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center py-6 text-slate-400 dark:text-white/60">
                                        Belum ada data kategori
                                        <br>
                                        <a href="{{ route('admin.kategori.create') }}"
                                           class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded mt-2 inline-block">
                                            <i class="fas fa-plus mr-2"></i> Tambah Kategori Pertama
                                        </a>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- PAGINATION --}}
                @if($kategori->hasPages())
                <div class="px-6 py-3">
                    {{ $kategori->links() }}
                </div>
                @endif

            </div>
        </div>
    </div>
</div>
@endsection
