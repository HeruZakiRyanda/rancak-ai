<?php

namespace App\Models;

use Database\Factories\BahasaFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bahasa extends Model
{
    /** @use HasFactory<BahasaFactory> */
    use HasFactory;

    protected $fillable = ['indonesia', 'minang', 'kategori', 'contoh'];
}
