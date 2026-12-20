<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $fillable = [
        'judul',
        'deskripsi',
        'kategori',
        'kategori_slug',
        'lokasi',
        'jadwal',
        'gambar',
        'unggulan',
    ];

    protected function casts(): array
    {
        return [
            'unggulan' => 'boolean',
        ];
    }
}
