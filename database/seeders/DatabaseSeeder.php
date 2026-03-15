<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kategori;
use App\Models\Event;
use App\Models\Peserta;
use App\Models\Pendaftaran;
use App\Models\Pembayaran;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Kategori
        $kategori = [
            ['nama_kategori' => 'Seminar', 'slug' => 'seminar', 'deskripsi' => 'Seminar pendidikan dan pengembangan diri'],
            ['nama_kategori' => 'Workshop', 'slug' => 'workshop', 'deskripsi' => 'Pelatihan praktis dan hands-on'],
            ['nama_kategori' => 'Webinar', 'slug' => 'webinar', 'deskripsi' => 'Seminar online interaktif'],
            ['nama_kategori' => 'Konferensi', 'slug' => 'konferensi', 'deskripsi' => 'Pertemuan formal untuk diskusi'],
            ['nama_kategori' => 'Pelatihan', 'slug' => 'pelatihan', 'deskripsi' => 'Program peningkatan kompetensi'],
        ];

        foreach ($kategori as $kat) {
            Kategori::create($kat);
        }

        // Event
        $events = [
            [
                'judul' => 'Seminar Digital Marketing 2024',
                'deskripsi' => 'Pelajari strategi pemasaran digital terbaru untuk bisnis Anda',
                'tanggal_waktu' => now()->addDays(15),
                'lokasi' => 'Hotel Grand Mercure, Jakarta',
                'harga' => 250000,
                'kapasitas' => 100,
                'kategori_id' => 1,
            ],
            [
                'judul' => 'Workshop Data Science for Beginners',
                'deskripsi' => 'Pelajari dasar-dasar data science dan machine learning',
                'tanggal_waktu' => now()->addDays(30),
                'lokasi' => 'Gedung Serbaguna, Bandung',
                'harga' => 500000,
                'kapasitas' => 50,
                'kategori_id' => 2,
            ],
            [
                'judul' => 'Webinar UI/UX Design Best Practices',
                'deskripsi' => 'Tips dan trik mendesain user experience yang baik',
                'tanggal_waktu' => now()->addDays(7),
                'lokasi' => 'Online (Zoom Meeting)',
                'harga' => 0,
                'kapasitas' => 200,
                'kategori_id' => 3,
            ],
        ];

        foreach ($events as $event) {
            Event::create($event);
        }

        // Peserta
        $peserta = [
            ['nama_lengkap' => 'Budi Santoso', 'email' => 'budi@email.com', 'nomor_telepon' => '081234567890'],
            ['nama_lengkap' => 'Siti Rahayu', 'email' => 'siti@email.com', 'nomor_telepon' => '081298765432'],
            ['nama_lengkap' => 'Ahmad Hidayat', 'email' => 'ahmad@email.com', 'nomor_telepon' => '081312345678'],
        ];

        foreach ($peserta as $p) {
            Peserta::create($p);
        }
    }
}
