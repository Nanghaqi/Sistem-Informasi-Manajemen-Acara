@extends('admin.layouts.template')

@section('title', 'Edit Event')
@section('page-title', 'Edit Event: ' . $event->judul)

@section('content')
<div class="w-full px-6 py-6 mx-auto">

    <div class="relative flex flex-col min-w-0 bg-white border-0 shadow-xl
                dark:bg-slate-850 rounded-2xl">

        {{-- HEADER --}}
        <div class="p-6 pb-0">
            <h6 class="dark:text-white flex items-center">
                <i class="fas fa-pen mr-2"></i>
                Edit Event: {{ $event->judul }}
            </h6>
        </div>

        {{-- FORM --}}
        <div class="flex-auto p-6">
            <form action="{{ route('admin.event.update', $event->id) }}"
                  method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                {{-- JUDUL --}}
                <div class="mb-4">
                    <label class="block text-sm font-medium mb-1">Judul Event *</label>
                    <input type="text" name="judul"
                           value="{{ old('judul', $event->judul) }}"
                           class="w-full rounded-lg border px-3 py-2 text-sm
                           @error('judul') border-red-500 @enderror">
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
                                    {{ old('kategori_id', $event->kategori_id) == $kat->id ? 'selected' : '' }}>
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
                               value="{{ old('tanggal_waktu', $event->tanggal_waktu->format('Y-m-d\TH:i')) }}"
                               class="w-full rounded-lg border px-3 py-2 text-sm
                               @error('tanggal_waktu') border-red-500 @enderror">
                        @error('tanggal_waktu')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                </div>

                {{-- LOKASI --}}
                <div class="mb-4">
                    <label class="block text-sm font-medium mb-1">Lokasi *</label>
                    <input type="text" name="lokasi"
                           value="{{ old('lokasi', $event->lokasi) }}"
                           class="w-full rounded-lg border px-3 py-2 text-sm
                           @error('lokasi') border-red-500 @enderror">
                    @error('lokasi')
                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- GRID 3 KOLOM --}}
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">

                    {{-- HARGA --}}
                    <div>
                        <label class="block text-sm font-medium mb-1">Harga (Rp) *</label>
                        <input type="number" name="harga"
                               value="{{ old('harga', $event->harga) }}"
                               class="w-full rounded-lg border px-3 py-2 text-sm">
                    </div>

                    {{-- KAPASITAS --}}
                    <div>
                        <label class="block text-sm font-medium mb-1">Kapasitas *</label>
                        <input type="number" name="kapasitas"
                               value="{{ old('kapasitas', $event->kapasitas) }}"
                               class="w-full rounded-lg border px-3 py-2 text-sm">
                        <p class="text-xs text-slate-400 mt-1">
                            Terisi: {{ $event->pendaftaran->count() }} peserta
                        </p>
                    </div>

                    {{-- STATUS --}}
                    <div class="flex items-center mt-6 space-x-2">
                        <input type="checkbox" name="status_aktif" value="1"
                               {{ $event->status_aktif ? 'checked' : '' }}>
                        <span class="text-sm">Event Aktif</span>
                    </div>

                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium mb-1">Gambar Event</label>

                    @if($event->gambar)
                        <div class="flex items-center gap-4 mb-3">
                            <img src="{{ asset('uploads/event/'.$event->gambar) }}"
                                alt="Gambar Event"
                                class="event-thumb">

                            <label class="flex items-center space-x-2 text-sm">
                                <input type="checkbox" name="hapus_gambar" value="1">
                                <span>Hapus gambar lama</span>
                            </label>
                        </div>
                    @endif

                    <input type="file" name="gambar"
                        class="w-full rounded-lg border px-3 py-2 text-sm">
                </div>


                {{-- DESKRIPSI --}}
                <div class="mb-6">
                    <label class="block text-sm font-medium mb-1">Deskripsi *</label>
                    <textarea name="deskripsi" rows="5"
                              class="w-full rounded-lg border px-3 py-2 text-sm">{{ old('deskripsi', $event->deskripsi) }}</textarea>
                </div>

                {{-- ACTION --}}
                <div class="flex justify-end gap-3">
                    <a href="{{ route('admin.event.index') }}"
                       class="px-4 py-2 rounded-lg bg-slate-500 text-white text-sm">
                        Kembali
                    </a>

                    <a href="{{ route('admin.event.show', $event->id) }}"
                       class="px-4 py-2 rounded-lg bg-cyan-500 text-white text-sm">
                        Lihat
                    </a>

                    <button type="submit"
                            class="px-4 py-2 rounded-lg bg-blue-500 text-white text-sm hover:bg-blue-600">
                        Perbarui
                    </button>
                </div>

            </form>
        </div>
    </div>

</div>
@endsection


@push('scripts')
<script>
    // Set minimum date to today
    document.addEventListener('DOMContentLoaded', function() {
        const now = new Date();
        const localDateTime = new Date(now.getTime() - now.getTimezoneOffset() * 60000)
            .toISOString()
            .slice(0, 16);
        document.getElementById('tanggal_waktu').min = localDateTime;
    });
</script>
@endpush
