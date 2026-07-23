<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Auth\Authenticatable as AuthenticatableTrait;
use Laravel\Sanctum\HasApiTokens;

class Guru extends Model implements Authenticatable
{
    use AuthenticatableTrait, HasApiTokens;

    protected $table = 'guru';

    protected $fillable = [
        'nama',
        'nip',
        'email',
        'password',
        'is_admin',
        'foto_url',
    ];

    protected $hidden = [
        'password',
    ];

    protected $casts = [
        'is_admin' => 'boolean',
    ];

    // Kelas dimana guru ini jadi wali kelas
    public function kelasWali()
    {
        return $this->hasMany(Kelas::class, 'wali_kelas_id');
    }

    // Mapel yang diajar guru ini (many-to-many)
    public function mapel()
    {
        return $this->belongsToMany(Mapel::class, 'guru_mapel', 'guru_id', 'mapel_id');
    }

    public function jadwal()
    {
        return $this->hasMany(Jadwal::class, 'guru_id');
    }

    // Absensi milik guru ini, difilter manual pake tipe (bukan FK)
    public function absensi()
    {
        return $this->hasMany(Absensi::class, 'user_id')->where('tipe', 'guru');
    }
}