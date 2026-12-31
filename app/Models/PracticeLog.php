<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PracticeLog extends Model
{
    protected $table = 'riwayat_latihan';

    protected $fillable = [
        'materi_belajar_id',
        'tugas_kelas_id',
        'mode_belajar',
        'tingkat_kelas',
        'jenis_modul',
        'jenis_game',
        'nilai_target',
        'jawaban_siswa',
        'skor_kepercayaan',
        'apakah_benar',
        'bintang_didapat',
        'pesan_umpan_balik',
        'waktu_latihan',
    ];

    protected function casts(): array
    {
        return [
            'tingkat_kelas' => 'integer',
            'skor_kepercayaan' => 'float',
            'apakah_benar' => 'boolean',
            'bintang_didapat' => 'integer',
            'waktu_latihan' => 'datetime',
        ];
    }

    public function material(): BelongsTo
    {
        return $this->belongsTo(LearningMaterial::class, 'materi_belajar_id');
    }

    public function assignment(): BelongsTo
    {
        return $this->belongsTo(Assignment::class, 'tugas_kelas_id');
    }
}
