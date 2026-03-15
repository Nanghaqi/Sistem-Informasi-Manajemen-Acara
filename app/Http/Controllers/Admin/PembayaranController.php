<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use App\Models\Pendaftaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PembayaranController extends Controller
{
    public function pending()
    {
        $pembayaran = Pembayaran::with(['pendaftaran.event', 'pendaftaran.peserta'])
                                ->where('status', 'menunggu')
                                ->latest()
                                ->paginate(10);

        return view('admin.pembayaran.pending', compact('pembayaran'));
    }

    public function create(Request $request)
    {
        $pendaftaran = null;

        if ($request->has('pendaftaran_id')) {
            $pendaftaran = Pendaftaran::with(['event', 'peserta'])->find($request->pendaftaran_id);
        }

        $pendaftaranList = Pendaftaran::whereDoesntHave('pembayaran')
                                     ->orWhereHas('pembayaran', function($q) {
                                         $q->whereIn('status', ['ditolak']);
                                     })
                                     ->with(['event', 'peserta'])
                                     ->get();

        return view('admin.pembayaran.create', compact('pendaftaran', 'pendaftaranList'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'pendaftaran_id' => 'required|exists:pendaftaran,id',
            'jumlah_bayar' => 'required|numeric|min:1',
            'metode_pembayaran' => 'required|string|max:50',
            'bukti_pembayaran' => 'nullable|image|max:2048'
        ]);

        // Cek apakah pendaftaran sudah memiliki pembayaran yang verified
        $existingPayment = Pembayaran::where('pendaftaran_id', $validated['pendaftaran_id'])
                                    ->where('status', 'terverifikasi')
                                    ->exists();

        if ($existingPayment) {
            return back()->with('error', 'Pendaftaran ini sudah memiliki pembayaran yang terverifikasi');
        }

        // Upload bukti pembayaran jika ada
        if ($request->hasFile('bukti_pembayaran')) {
            $validated['bukti_pembayaran'] = $request->file('bukti_pembayaran')->store('payment-proofs', 'public');
        }

        // Set status default
        $validated['status'] = 'menunggu';

        Pembayaran::create($validated);

        return redirect()->route('admin.pembayaran.pending')
                        ->with('success', 'Data pembayaran berhasil ditambahkan');
    }

    public function show($id)
    {
        $pembayaran = Pembayaran::with(['pendaftaran.event', 'pendaftaran.peserta'])
                               ->findOrFail($id);

        return view('admin.pembayaran.show', compact('pembayaran'));
    }

    public function verify(Request $request, $id)
    {
        $pembayaran = Pembayaran::findOrFail($id);

        $request->validate([
            'catatan' => 'nullable'
        ]);

        $pembayaran->update([
            'status' => 'terverifikasi',
            'tanggal_bayar' => now()
        ]);

        // Update status pendaftaran menjadi terkonfirmasi
        $pembayaran->pendaftaran->update(['status' => 'terkonfirmasi']);

        return back()->with('success', 'Pembayaran berhasil diverifikasi');
    }

    public function reject(Request $request, $id)
    {
        $pembayaran = Pembayaran::findOrFail($id);

        $request->validate([
            'alasan' => 'required'
        ]);

        $pembayaran->update([
            'status' => 'ditolak'
        ]);

        // Hapus file bukti pembayaran jika ada
        if ($pembayaran->bukti_pembayaran) {
            Storage::disk('public')->delete($pembayaran->bukti_pembayaran);
            $pembayaran->update(['bukti_pembayaran' => null]);
        }

        return back()->with('success', 'Pembayaran telah ditolak');
    }

    public function destroy($id)
    {
        $pembayaran = Pembayaran::findOrFail($id);

        if ($pembayaran->bukti_pembayaran) {
            Storage::disk('public')->delete($pembayaran->bukti_pembayaran);
        }

        $pembayaran->delete();

        return redirect()->route('admin.pembayaran.pending')
                        ->with('success', 'Data pembayaran berhasil dihapus');
    }
}
