<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LearningMaterial extends Model
{
    protected $table = 'materi_belajar';

    protected $fillable = [
        'tingkat_kelas',
        'kategori',
        'huruf',
        'judul',
        'teks_materi',
        'cara_baca',
        'contoh_kalimat',
        'urutan',
    ];

    protected function casts(): array
    {
        return [
            'tingkat_kelas' => 'integer',
            'urutan' => 'integer',
        ];
    }

    public function practiceLogs(): HasMany
    {
        return $this->hasMany(PracticeLog::class, 'materi_belajar_id');
    }
}
