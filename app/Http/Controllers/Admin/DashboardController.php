<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Peserta;
use App\Models\Pendaftaran;
use App\Models\Pembayaran;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Ambil data statistik
        $total_event = Event::count();
        $total_peserta = Peserta::count();
        $total_pendaftaran = Pendaftaran::count();
        $pendaftaran_baru = Pendaftaran::where('status', 'menunggu')->count();
        $pembayaran_pending = Pembayaran::where('status', 'menunggu')->count();

        // Event mendatang (5 terdekat)
        $event_mendatang = Event::where('status_aktif', true)
                                ->where('tanggal_waktu', '>', now())
                                ->orderBy('tanggal_waktu', 'asc')
                                ->take(5)
                                ->get();

        // Pendaftaran terbaru
        $pendaftaran_terbaru = Pendaftaran::with(['event', 'peserta'])
                                        ->latest()
                                        ->take(5)
                                        ->get();

        // Event dengan peserta terbanyak
        $event_populer = Event::withCount('pendaftaran')
                             ->orderBy('pendaftaran_count', 'desc')
                             ->take(5)
                             ->get();

        return view('admin.dashboard.index', [
            'total_event' => $total_event,
            'total_peserta' => $total_peserta,
            'total_pendaftaran' => $total_pendaftaran,
            'pendaftaran_baru' => $pendaftaran_baru,
            'pembayaran_pending' => $pembayaran_pending,
            'event_mendatang' => $event_mendatang,
            'pendaftaran_terbaru' => $pendaftaran_terbaru,
            'event_populer' => $event_populer
        ]);
    }
}
