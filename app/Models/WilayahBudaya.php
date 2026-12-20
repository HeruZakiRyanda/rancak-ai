<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WilayahBudaya extends Model
{
    protected $fillable = [
        'nama',
        'slug',
        'jenis',
        'label',
        'deskripsi',
        'daerah',
    ];
}
