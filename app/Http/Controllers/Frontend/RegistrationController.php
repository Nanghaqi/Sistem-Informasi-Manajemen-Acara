<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Peserta;
use App\Models\Pendaftaran;
use Illuminate\Http\Request;

class RegistrationController extends Controller
{
    public function create($event_id)
    {
        $event = Event::findOrFail($event_id);

        // Cek kuota
        if ($event->kuota_tersedia <= 0) {
            return redirect()->route('events.show', $event->id)
                           ->with('error', 'Maaf, kuota untuk event ini sudah penuh.');
        }

        return view('frontend.registration', compact('event'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'event_id' => 'required|exists:event,id',
            'nama_lengkap' => 'required|max:100',
            'email' => 'required|email',
            'nomor_telepon' => 'required|max:20',
            'institusi' => 'nullable|max:100',
            'jabatan' => 'nullable|max:50',
            'alamat' => 'nullable'
        ]);

        // Cek kuota event
        $event = Event::findOrFail($validated['event_id']);
        if ($event->kuota_tersedia <= 0) {
            return back()->with('error', 'Maaf, kuota event ini sudah penuh.');
        }
        $peserta = Peserta::where('email', $validated['email'])->first();

        if (!$peserta) {
            $peserta = Peserta::create([
                'nama_lengkap' => $validated['nama_lengkap'],
                'email' => $validated['email'],
                'nomor_telepon' => $validated['nomor_telepon'],
                'institusi' => $validated['institusi'],
                'jabatan' => $validated['jabatan'],
                'alamat' => $validated['alamat']
            ]);
        } else {
            $peserta->update([
                'nomor_telepon' => $validated['nomor_telepon'],
                'institusi' => $validated['institusi'],
                'jabatan' => $validated['jabatan'],
                'alamat' => $validated['alamat']
            ]);
        }
        $existingRegistration = Pendaftaran::where('event_id', $validated['event_id'])
                                          ->where('peserta_id', $peserta->id)
                                          ->where('status', '!=', 'batal')
                                          ->exists();

        if ($existingRegistration) {
            return back()->with('error', 'Anda sudah terdaftar di event ini.');
        }

        $pendaftaran = Pendaftaran::create([
            'event_id' => $validated['event_id'],
            'peserta_id' => $peserta->id,
            'status' => 'menunggu'
        ]);

        return redirect()->route('profile.show', $pendaftaran->kode_pendaftaran)
                       ->with('success', 'Pendaftaran berhasil! Simpan kode pendaftaran Anda.');
    }

    public function check()
    {
        return view('frontend.check-registration');
    }

    public function status(Request $request)
    {
        $request->validate([
            'kode_pendaftaran' => 'required'
        ]);

        $pendaftaran = Pendaftaran::with(['event', 'peserta', 'pembayaran'])
                                 ->where('kode_pendaftaran', $request->kode_pendaftaran)
                                 ->first();

        if (!$pendaftaran) {
            return back()->with('error', 'Kode pendaftaran tidak ditemukan.');
        }

        return view('frontend.registration-status', compact('pendaftaran'));
    }
}
