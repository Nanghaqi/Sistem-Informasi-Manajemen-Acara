@extends('admin.layouts.template')

@section('title', 'Tambah Event')
@section('page-title', 'Tambah Event Baru')

@section('content')
<div class="w-full px-6 py-6 mx-auto">

    <div class="relative flex flex-col min-w-0 bg-white border-0 shadow-xl
                dark:bg-slate-850 rounded-2xl">

        {{-- HEADER --}}
        <div class="p-6 pb-0">
            <h6 class="dark:text-white flex items-center">
                <i class="fas fa-plus-circle mr-2"></i>
                Form Tambah Event
            </h6>
        </div>

        {{-- FORM --}}
        <div class="flex-auto p-6">
            <form action="{{ route('admin.event.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                {{-- JUDUL (FULL) --}}
                <div class="mb-4">
                    <label class="block text-sm font-medium mb-1">Judul Event *</label>
                    <input type="text" name="judul" value="{{ old('judul') }}"
                           class="w-full rounded-lg border px-3 py-2 text-sm
                           @error('judul') border-red-500 @enderror"
                           placeholder="Masukkan judul event">
                    @error('judul')
                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- GRID 2 KOLOM --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">

                    {{-- KATEGORI --}}
                    <div>
                        <label class="block text-sm font-medium mb-1">Kategori *</label>
                        <select name="kategori_id"
                                class="w-full rounded-lg border px-3 py-2 text-sm
                                @error('kategori_id') border-red-500 @enderror">
                            <option value="">Pilih Kategori</option>
                            @foreach($kategori as $kat)
                                <option value="{{ $kat->id }}"
                                    {{ old('kategori_id') == $kat->id ? 'selected' : '' }}>
                                    {{ $kat->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                        @error('kategori_id')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- TANGGAL --}}
                    <div>
                        <label class="block text-sm font-medium mb-1">Tanggal & Waktu *</label>
                        <input type="datetime-local" name="tanggal_waktu"
                               value="{{ old('tanggal_waktu') }}"
                               class="w-full rounded-lg border px-3 py-2 text-sm
                               @error('tanggal_waktu') border-red-500 @enderror">
                        @error('tanggal_waktu')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                </div>

                {{-- LOKASI (FULL) --}}
                <div class="mb-4">
                    <label class="block text-sm font-medium mb-1">Lokasi *</label>
                    <input type="text" name="lokasi" value="{{ old('lokasi') }}"
                           class="w-full rounded-lg border px-3 py-2 text-sm
                           @error('lokasi') border-red-500 @enderror"
                           placeholder="Contoh: Hotel Grand Mercure">
                    @error('lokasi')
                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- GRID 3 KOLOM --}}
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">

                    {{-- HARGA --}}
                    <div>
                        <label class="block text-sm font-medium mb-1">Harga (Rp) *</label>
                        <input type="number" name="harga" value="{{ old('harga',0) }}"
                               class="w-full rounded-lg border px-3 py-2 text-sm">
                        <p class="text-xs text-slate-400 mt-1">Isi 0 jika gratis</p>
                    </div>

                    {{-- KAPASITAS --}}
                    <div>
                        <label class="block text-sm font-medium mb-1">Kapasitas *</label>
                        <input type="number" name="kapasitas" value="{{ old('kapasitas',50) }}"
                               class="w-full rounded-lg border px-3 py-2 text-sm">
                    </div>

                    {{-- STATUS --}}
                    <div class="flex items-center mt-6 space-x-2">
                        <input type="checkbox" name="status_aktif" value="1" checked>
                        <span class="text-sm">Event Aktif</span>
                    </div>

                </div>

                {{-- GAMBAR --}}
                <div class="mb-4">
                    <label class="form-label">Upload Foto</label>
                        <input type="file" name="gambar" id="gambar"class="form-control @error('gambar') is-invalid @enderror">
                            @error('gambar')
                                <div class="text-danger mt-2">{{ $message }}</div>
                            @enderror
                </div>

                {{-- DESKRIPSI --}}
                <div class="mb-6">
                    <label class="block text-sm font-medium mb-1">Deskripsi *</label>
                    <textarea name="deskripsi" rows="5"
                              class="w-full rounded-lg border px-3 py-2 text-sm">{{ old('deskripsi') }}</textarea>
                </div>

                {{-- BUTTON --}}
                <div class="flex justify-end gap-3">
                    <a href="{{ route('admin.event.index') }}"
                       class="px-4 py-2 rounded-lg bg-slate-500 text-white text-sm">
                        Kembali
                    </a>

                    <button type="submit"
                            class="px-4 py-2 rounded-lg bg-blue-500 text-white text-sm hover:bg-blue-600">
                        Simpan Event
                    </button>
                </div>

            </form>
        </div>
    </div>

</div>
@endsection

