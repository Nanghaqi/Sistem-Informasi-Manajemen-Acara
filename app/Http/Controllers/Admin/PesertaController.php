<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Peserta;
use App\Models\Event;
use Illuminate\Http\Request;

class PesertaController extends Controller
{
    public function index()
    {
        $peserta = Peserta::withCount('pendaftaran')
                         ->latest()
                         ->paginate(10);

        return view('admin.peserta.index', compact('peserta'));
    }

    public function create()
    {
        $events = Event::where('status_aktif', true)
                      ->where('tanggal_waktu', '>', now())
                      ->get();

        return view('admin.peserta.create', compact('events'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_lengkap' => 'required|max:100',
            'email' => 'required|email|unique:peserta,email',
            'nomor_telepon' => 'required|max:20',
            'alamat' => 'nullable',
            'institusi' => 'nullable|max:100',
            'jabatan' => 'nullable|max:50'
        ]);

        $peserta = Peserta::create($validated);

        if ($request->has('event_id') && $request->event_id) {
            $event = Event::find($request->event_id);
            if ($event && $event->kuota_tersedia > 0) {
                $event->pendaftaran()->create([
                    'peserta_id' => $peserta->id,
                    'status' => 'terkonfirmasi'
                ]);
            }
        }

        return redirect()->route('admin.peserta.index')
                        ->with('success', 'Peserta berhasil ditambahkan');
    }

    public function show(Peserta $peserta)
    {
        $pendaftaran = $peserta->pendaftaran()
                              ->with(['event', 'pembayaran'])
                              ->latest()
                              ->paginate(10);

        return view('admin.peserta.show', compact('peserta', 'pendaftaran'));
    }

    public function edit(Peserta $peserta)
    {
        return view('admin.peserta.edit', compact('peserta'));
    }

    public function update(Request $request, Peserta $peserta)
    {
        $validated = $request->validate([
            'nama_lengkap' => 'required|max:100',
            'email' => 'required|email|unique:peserta,email,' . $peserta->id,
            'nomor_telepon' => 'required|max:20',
            'alamat' => 'nullable',
            'institusi' => 'nullable|max:100',
            'jabatan' => 'nullable|max:50'
        ]);

        $peserta->update($validated);

        return redirect()->route('admin.peserta.index')
                        ->with('success', 'Data peserta berhasil diperbarui');
    }

    public function destroy(Peserta $peserta)
    {
        if ($peserta->pendaftaran()->count() > 0) {
            return redirect()->route('admin.peserta.index')
                            ->with('error', 'Tidak dapat menghapus peserta karena memiliki riwayat pendaftaran');
        }

        $peserta->delete();

        return redirect()->route('admin.peserta.index')
                        ->with('success', 'Peserta berhasil dihapus');
    }
}
