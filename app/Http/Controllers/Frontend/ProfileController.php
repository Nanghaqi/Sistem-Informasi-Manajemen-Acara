<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Pendaftaran;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function show($registration_code)
    {
        $pendaftaran = Pendaftaran::with(['event', 'peserta', 'pembayaran'])
                                 ->where('kode_pendaftaran', $registration_code)
                                 ->firstOrFail();

        return view('frontend.profile', compact('pendaftaran'));
    }
}
