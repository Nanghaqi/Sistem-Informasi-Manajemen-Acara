<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    use HasFactory;

    protected $table = 'kategori';
    protected $primaryKey = 'id';

    protected $fillable = [
        'nama_kategori',
        'slug',
        'deskripsi'
    ];

    // Relasi ke Event
    public function events()
    {
        return $this->hasMany(Event::class, 'kategori_id');
    }
}
