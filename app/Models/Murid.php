<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Auth\Authenticatable as AuthenticatableTrait;
use Laravel\Sanctum\HasApiTokens;

class Murid extends Model implements Authenticatable
{
    use AuthenticatableTrait, HasApiTokens;

    protected $table = 'murid';

    protected $fillable = [
        'nama',
        'nis',
        'nisn',
        'email',
        'password',
        'kelas_id',
        'foto_url',
    ];

    protected $hidden = [
        'password',
    ];

    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }

    // Absensi milik murid ini, difilter manual pake tipe (bukan FK)
    public function absensi()
    {
        return $this->hasMany(Absensi::class, 'user_id')->where('tipe', 'murid');
    }
}