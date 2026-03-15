<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::with('kategori')->latest()->paginate(10);
        return view('admin.event.index', compact('events'));
    }

    public function create()
    {
        $kategori = \App\Models\Kategori::all();
        return view('admin.event.create', compact('kategori'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|max:200',
            'deskripsi' => 'required',
            'tanggal_waktu' => 'required|date',
            'lokasi' => 'required',
            'harga' => 'required|numeric|min:0',
            'kapasitas' => 'required|integer|min:1',
            'kategori_id' => 'required|exists:kategori,id',
            'gambar' => 'required| image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $gambar = $request->file('gambar');
        $filename = time().'-'.uniqid().'.'.$gambar->getClientOriginalExtension();
        $gambar->move(public_path('uploads/event'), $filename);
        $validated['gambar'] = $filename;

        Event::create($validated);

        return redirect()->route('admin.event.index')
                        ->with('success', 'Event berhasil ditambahkan');
    }

    public function show(Event $event)
    {
        $pendaftaran = $event->pendaftaran()->with(['peserta', 'pembayaran'])->get();
        return view('admin.event.show', compact('event', 'pendaftaran'));
    }

    public function edit(Event $event)
    {
        $kategori = \App\Models\Kategori::all();
        return view('admin.event.edit', compact('event', 'kategori'));
    }

    public function update(Request $request, Event $event)
    {
        $validated = $request->validate([
            'judul'         => 'required|max:200',
            'deskripsi'     => 'required',
            'tanggal_waktu' => 'required|date',
            'lokasi'        => 'required',
            'harga'         => 'required|numeric|min:0',
            'kapasitas'     => 'required|integer|min:1',
            'kategori_id'   => 'required|exists:kategori,id',
            'gambar'        => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'status_aktif'  => 'boolean',
        ]);
        if ($request->has('hapus_gambar') && $event->gambar) {
            $oldPath = public_path('uploads/event/'.$event->gambar);
            if (file_exists($oldPath)) {
                unlink($oldPath);
            }
            $validated['gambar'] = null;
        }
        if ($request->hasFile('gambar')) {
            if ($event->gambar) {
                $oldPath = public_path('uploads/event/'.$event->gambar);
                if (file_exists($oldPath)) {
                    unlink($oldPath);
                }
            }

            $gambar   = $request->file('gambar');
            $filename = time().'-'.uniqid().'.'.$gambar->getClientOriginalExtension();
            $gambar->move(public_path('uploads/event'), $filename);

            $validated['gambar'] = $filename;
        }

        $event->update($validated);

        return redirect()
            ->route('admin.event.index')
            ->with('success', 'Event berhasil diperbarui');
    }


    public function destroy(Event $event)
    {
        if ($event->gambar) {
            Storage::disk('public')->delete($event->gambar);
        }

        $event->delete();

        return redirect()->route('admin.event.index')
                        ->with('success', 'Event berhasil dihapus');
    }
}
