<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AlatMusik extends Model
{
    protected $fillable = [
        'nama',
        'slug',
        'kategori',
        'kategori_slug',
        'asal',
        'deskripsi',
        'cara_memainkan',
        'bahan',
        'gambar',
    ];
}
