<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Sekolah extends Model
{
    protected $table = 'sekolah';

    protected $fillable = [
        'nama_sekolah',
        'npsn',
        'alamat',
    ];

    public function daftarKelas(): HasMany
    {
        return $this->hasMany(Kelas::class, 'sekolah_id');
    }

    public function guru(): HasMany
    {
        return $this->hasMany(User::class, 'sekolah_id');
    }
}
