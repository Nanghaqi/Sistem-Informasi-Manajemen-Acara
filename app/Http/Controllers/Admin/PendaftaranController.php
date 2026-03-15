<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pendaftaran;
use App\Models\Event;
use App\Models\Peserta;
use App\Models\Pembayaran;
use Illuminate\Http\Request;

class PendaftaranController extends Controller
{
    public function index()
    {
        $pendaftaran = Pendaftaran::with(['event', 'peserta', 'pembayaran'])
                                 ->latest()
                                 ->paginate(10);

        return view('admin.pendaftaran.index', compact('pendaftaran'));
    }

    public function create()
    {
        $events = Event::where('status_aktif', true)
                      ->where('tanggal_waktu', '>', now())
                      ->get();

        $peserta = Peserta::all();

        return view('admin.pendaftaran.create', compact('events', 'peserta'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'event_id' => 'required|exists:event,id',
            'peserta_id' => 'required|exists:peserta,id',
            'catatan' => 'nullable'
        ]);
        $event = Event::findOrFail($validated['event_id']);

        if ($event->kuota_tersedia <= 0) {
            return back()->with('error', 'Maaf, kuota event ini sudah penuh');
        }
        $sudahDaftar = Pendaftaran::where('event_id', $validated['event_id'])
                                 ->where('peserta_id', $validated['peserta_id'])
                                 ->whereIn('status', ['menunggu', 'terkonfirmasi'])
                                 ->exists();

        if ($sudahDaftar) {
            return back()->with('error', 'Peserta sudah terdaftar di event ini');
        }
        $pendaftaran = Pendaftaran::create($validated);

        return redirect()->route('admin.pendaftaran.show', $pendaftaran->id)
                        ->with('success', 'Pendaftaran berhasil ditambahkan');
    }

    public function show($id)
    {
        $pendaftaran = Pendaftaran::with(['event', 'peserta', 'pembayaran'])
                                 ->findOrFail($id);

        return view('admin.pendaftaran.show', compact('pendaftaran'));
    }

    public function edit($id)
    {
        $pendaftaran = Pendaftaran::findOrFail($id);
        $events = Event::where('status_aktif', true)->get();
        $peserta = Peserta::all();

        return view('admin.pendaftaran.edit', compact('pendaftaran', 'events', 'peserta'));
    }

    public function update(Request $request, $id)
    {
        $pendaftaran = Pendaftaran::findOrFail($id);

        $validated = $request->validate([
            'event_id' => 'required|exists:event,id',
            'peserta_id' => 'required|exists:peserta,id',
            'catatan' => 'nullable'
        ]);
        if ($pendaftaran->event_id != $validated['event_id']) {
            $event = Event::findOrFail($validated['event_id']);

            if ($event->kuota_tersedia <= 0) {
                return back()->with('error', 'Maaf, kuota event tujuan sudah penuh');
            }
        }
        if ($pendaftaran->event_id != $validated['event_id'] ||
            $pendaftaran->peserta_id != $validated['peserta_id']) {

            $sudahDaftar = Pendaftaran::where('event_id', $validated['event_id'])
                                     ->where('peserta_id', $validated['peserta_id'])
                                     ->where('id', '!=', $id)
                                     ->whereIn('status', ['menunggu', 'terkonfirmasi'])
                                     ->exists();

            if ($sudahDaftar) {
                return back()->with('error', 'Peserta sudah terdaftar di event ini');
            }
        }

        $pendaftaran->update($validated);

        return redirect()->route('admin.pendaftaran.show', $pendaftaran->id)
                        ->with('success', 'Pendaftaran berhasil diperbarui');
    }

    public function destroy($id)
    {
        $pendaftaran = Pendaftaran::findOrFail($id);
        if ($pendaftaran->pembayaran) {
            $pendaftaran->pembayaran->delete();
        }

        $pendaftaran->delete();

        return redirect()->route('admin.pendaftaran.index')
                        ->with('success', 'Pendaftaran berhasil dihapus');
    }

    public function updateStatus(Request $request, $id)
    {
        $pendaftaran = Pendaftaran::findOrFail($id);

        $request->validate([
            'status' => 'required|in:menunggu,terkonfirmasi,hadir,batal'
        ]);

        $pendaftaran->update(['status' => $request->status]);

        return back()->with('success', 'Status pendaftaran berhasil diperbarui');
    }

    public function verifikasiPembayaran($id)
    {
        $pendaftaran = Pendaftaran::with('pembayaran')->findOrFail($id);

        if (!$pendaftaran->pembayaran) {
            return back()->with('error', 'Tidak ada data pembayaran untuk pendaftaran ini');
        }

        $pendaftaran->pembayaran->update([
            'status' => 'terverifikasi',
            'tanggal_bayar' => now()
        ]);

        $pendaftaran->update(['status' => 'terkonfirmasi']);

        return back()->with('success', 'Pembayaran berhasil diverifikasi');
    }
}
