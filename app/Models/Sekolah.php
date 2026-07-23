<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sekolah extends Model
{
    protected $table = 'sekolah';

    protected $fillable = [
        'nama',
        'lat',
        'lon',
        'radius_meter',
        'jam_masuk',
    ];

    protected $casts = [
        'lat' => 'float',
        'lon' => 'float',
        'radius_meter' => 'integer',
    ];
}