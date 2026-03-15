<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Peserta extends Model
{
    use HasFactory;

    protected $table = 'peserta';
    protected $primaryKey = 'id';

    protected $fillable = [
        'nama_lengkap',
        'email',
        'nomor_telepon',
        'alamat',
        'institusi',
        'jabatan'
    ];

    // Relasi ke Pendaftaran
    public function pendaftaran()
    {
        return $this->hasMany(Pendaftaran::class, 'peserta_id');
    }

    // Accessor untuk nama singkat
    public function getNamaSingkatAttribute()
    {
        $words = explode(' ', $this->nama_lengkap);
        return $words[0] . ' ' . (isset($words[1]) ? substr($words[1], 0, 1) . '.' : '');
    }
}
