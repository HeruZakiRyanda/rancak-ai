<?php

namespace App\Models;

use Database\Factories\CeritaFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cerita extends Model
{
    /** @use HasFactory<CeritaFactory> */
    use HasFactory;

    protected $fillable = ['judul', 'isi', 'gambar'];
}
