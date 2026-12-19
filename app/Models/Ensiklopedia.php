<?php

namespace App\Models;

use Database\Factories\EnsiklopediaFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ensiklopedia extends Model
{
    /** @use HasFactory<EnsiklopediaFactory> */
    use HasFactory;

    protected $fillable = ['nama', 'deskripsi', 'gambar', 'kategori'];
}
