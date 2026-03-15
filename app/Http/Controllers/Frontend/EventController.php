<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Kategori;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index()
    {
        $upcomingEvents = Event::where('status_aktif', true)
                               ->where('tanggal_waktu', '>', now())
                               ->orderBy('tanggal_waktu', 'asc')
                               ->take(3)
                               ->get();

        $freeEvents = Event::where('status_aktif', true)
                          ->where('harga', 0)
                          ->where('tanggal_waktu', '>', now())
                          ->take(3)
                          ->get();

        $categories = Kategori::has('events')->take(6)->get();

        $totalEvents = Event::where('status_aktif', true)->count();
        $totalParticipants = \App\Models\Peserta::count();

        return view('frontend.index', compact(
            'upcomingEvents',
            'freeEvents',
            'categories',
            'totalEvents',
            'totalParticipants'
        ));
    }

    public function events(Request $request)
    {
        $query = Event::where('status_aktif', true)
                     ->where('tanggal_waktu', '>', now())
                     ->with('kategori');

        // Filter by kategori
        if ($request->has('kategori') && $request->kategori != 'all') {
            $query->whereHas('kategori', function($q) use ($request) {
                $q->where('slug', $request->kategori);
            });
        }

        // Filter by harga
        if ($request->has('harga')) {
            if ($request->harga == 'free') {
                $query->where('harga', 0);
            } elseif ($request->harga == 'paid') {
                $query->where('harga', '>', 0);
            }
        }

        // Search
        if ($request->has('search')) {
            $query->where('judul', 'like', '%' . $request->search . '%')
                  ->orWhere('deskripsi', 'like', '%' . $request->search . '%');
        }

        $events = $query->orderBy('tanggal_waktu', 'asc')->paginate(9);
        $categories = Kategori::has('events')->get();

        return view('frontend.events', compact('events', 'categories'));
    }

    public function show($id)
    {
        $event = Event::with('kategori')->findOrFail($id);
        if (!$event->status_aktif || $event->tanggal_waktu < now()) {
            abort(404);
        }
        $relatedEvents = Event::where('kategori_id', $event->kategori_id)
                             ->where('id', '!=', $id)
                             ->where('status_aktif', true)
                             ->where('tanggal_waktu', '>', now())
                             ->take(3)
                             ->get();

        return view('frontend.event-detail', compact('event', 'relatedEvents'));
    }
}
