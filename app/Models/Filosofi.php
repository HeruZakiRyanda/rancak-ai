<?php

namespace App\Models;

use Database\Factories\FilosofiFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Filosofi extends Model
{
    /** @use HasFactory<FilosofiFactory> */
    use HasFactory;

    protected $fillable = [
        'judul',
        'makna',
        'deskripsi',
        'kategori',
        'gambar',
    ];
}
