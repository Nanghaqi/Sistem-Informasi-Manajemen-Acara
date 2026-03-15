<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Pendaftaran extends Model
{
    use HasFactory;

    protected $table = 'pendaftaran';
    protected $primaryKey = 'id';

    protected $fillable = [
        'event_id',
        'peserta_id',
        'kode_pendaftaran',
        'status',
        'catatan'
    ];

    // Relasi ke Event
    public function event()
    {
        return $this->belongsTo(Event::class, 'event_id');
    }

    // Relasi ke Peserta
    public function peserta()
    {
        return $this->belongsTo(Peserta::class, 'peserta_id');
    }

    // Relasi ke Pembayaran
    public function pembayaran()
    {
        return $this->hasOne(Pembayaran::class, 'pendaftaran_id');
    }

    // Boot method untuk generate kode pendaftaran
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $model->kode_pendaftaran = 'REG-' . date('Ymd') . '-' . Str::upper(Str::random(6));
        });
    }
}
