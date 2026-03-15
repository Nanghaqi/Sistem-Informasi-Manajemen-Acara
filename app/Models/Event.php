<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Event extends Model
{
    use HasFactory;

    protected $table = 'event';
    protected $primaryKey = 'id';

    protected $fillable = [
        'judul',
        'deskripsi',
        'tanggal_waktu',
        'lokasi',
        'harga',
        'kapasitas',
        'kategori_id',
        'gambar',
        'status_aktif'
    ];

    protected $casts = [
        'tanggal_waktu' => 'datetime',
        'harga' => 'decimal:2',
        'kapasitas' => 'integer',
        'status_aktif' => 'boolean'
    ];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }
    public function pendaftaran()
    {
        return $this->hasMany(Pendaftaran::class, 'event_id');
    }
    public function getHargaFormatAttribute()
    {
        return 'Rp ' . number_format($this->harga, 0, ',', '.');
    }
    public function getTanggalFormatAttribute()
    {
        setlocale(LC_TIME, 'id_ID');
        return strftime('%A, %d %B %Y', strtotime($this->tanggal_waktu));
    }

    public function getKuotaTersediaAttribute()
    {
        $terdaftar = $this->pendaftaran()->where('status', '!=', 'batal')->count();
        return $this->kapasitas - $terdaftar;
    }

}
