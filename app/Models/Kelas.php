<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kelas extends Model
{
    protected $table = 'kelas';

    protected $fillable = [
        'sekolah_id',
        'guru_id',
        'nama_kelas',
        'tingkat_kelas',
        'token_orang_tua',
    ];

    protected function casts(): array
    {
        return [
            'tingkat_kelas' => 'integer',
        ];
    }

    public function sekolah(): BelongsTo
    {
        return $this->belongsTo(Sekolah::class, 'sekolah_id');
    }

    public function guru(): BelongsTo
    {
        return $this->belongsTo(User::class, 'guru_id');
    }

    public function tugas(): HasMany
    {
        return $this->hasMany(Assignment::class, 'kelas_id');
    }
}
