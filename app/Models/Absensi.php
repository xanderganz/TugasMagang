<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Absensi extends Model
{
    protected $table = 'absensi';

    protected $fillable = [
        'user_id',
        'tipe',
        'foto_url',
        'lat',
        'lon',
        'waktu',
        'status',
        'waktu_pulang',
        'foto_pulang_url',
    ];

    protected $casts = [
        'lat' => 'float',
        'lon' => 'float',
        'waktu' => 'datetime',
    ];

    // Ambil record Guru atau Murid sesuai kolom tipe (bukan FK relation biasa)
    public function user(): Guru|Murid|null
    {
        return $this->tipe === 'guru'
            ? Guru::find($this->user_id)
            : Murid::find($this->user_id);
    }

    protected function serializeDate(\DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }
}