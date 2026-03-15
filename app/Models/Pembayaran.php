<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Pembayaran extends Model
{
    use HasFactory;

    protected $table = 'pembayaran';
    protected $primaryKey = 'id';

    protected $fillable = [
        'pendaftaran_id',
        'jumlah_bayar',
        'metode_pembayaran',
        'bukti_pembayaran',
        'status',
        'tanggal_bayar'
    ];

    protected $casts = [
        'jumlah_bayar' => 'decimal:2',
        'tanggal_bayar' => 'datetime'
    ];

    // Relasi ke Pendaftaran
    public function pendaftaran()
    {
        return $this->belongsTo(Pendaftaran::class, 'pendaftaran_id');
    }

    public function getJumlahBayarFormatAttribute()
    {
        $jumlah = $this->jumlah_bayar ?? 0;
        return 'Rp ' . number_format(
            num: (float) $jumlah,
            decimals: 0,
            decimal_separator: ",",
            thousands_separator: "."
        );
    }

}
