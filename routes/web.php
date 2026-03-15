<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\PesertaController;
use App\Http\Controllers\Admin\PendaftaranController;
use App\Http\Controllers\Admin\PembayaranController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Frontend\EventController as FrontendEventController;
use App\Http\Controllers\Frontend\RegistrationController;
use App\Http\Controllers\Frontend\ProfileController;

Route::get('/', [FrontendEventController::class, 'index'])->name('home');
Route::get('/events', [FrontendEventController::class, 'events'])->name('events.index');
Route::get('/events/{id}', [FrontendEventController::class, 'show'])->name('events.show');
Route::get('/register/{event_id}', [RegistrationController::class, 'create'])->name('registration.create');
Route::post('/register', [RegistrationController::class, 'store'])->name('registration.store');
Route::get('/registration/check', [RegistrationController::class, 'check'])->name('registration.check');
Route::post('/registration/status', [RegistrationController::class, 'status'])->name('registration.status');

// Profile
Route::get('/profile/{registration_code}', [ProfileController::class, 'show'])->name('profile.show');
Route::prefix('admin')->name('admin.')->group(function () {
Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::get('event/datatable', [EventController::class, 'datatable'])->name('event.datatable');

Route::resource('event', EventController::class);
Route::resource('kategori', KategoriController::class);
Route::resource('peserta', PesertaController::class)->parameters([
        'peserta' => 'peserta'
    ]);
    Route::resource('pendaftaran', PendaftaranController::class)->except(['show']);
    Route::get('pendaftaran/{id}', [PendaftaranController::class, 'show'])->name('pendaftaran.show');
    Route::put('pendaftaran/{id}/status', [PendaftaranController::class, 'updateStatus'])->name('pendaftaran.status');
    Route::put('pendaftaran/{id}/verifikasi', [PendaftaranController::class, 'verifikasiPembayaran'])->name('pendaftaran.verifikasi');
    Route::get('pembayaran/pending', [PembayaranController::class, 'pending'])->name('pembayaran.pending');
    Route::get('pembayaran/create', [PembayaranController::class, 'create'])->name('pembayaran.create');
    Route::post('pembayaran', [PembayaranController::class, 'store'])->name('pembayaran.store');
    Route::get('pembayaran/{id}', [PembayaranController::class, 'show'])->name('pembayaran.show');
    Route::put('pembayaran/{id}/verify', [PembayaranController::class, 'verify'])->name('pembayaran.verify');
    Route::put('pembayaran/{id}/reject', [PembayaranController::class, 'reject'])->name('pembayaran.reject');
    Route::delete('pembayaran/{id}', [PembayaranController::class, 'destroy'])->name('pembayaran.destroy');
});

Route::get('/login', function () {
    return 'Login Page - Silakan setup authentication';
})->name('login');

Route::get('/logout', function () {
    return redirect('/')->with('success', 'Anda telah logout');
})->name('logout');
