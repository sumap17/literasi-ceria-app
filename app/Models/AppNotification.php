<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AppNotification extends Model
{
    protected $table = 'notifikasi';

    protected $fillable = [
        'tugas_kelas_id',
        'penerima',
        'jenis',
        'judul',
        'pesan',
        'sudah_dibaca',
        'terkirim_fcm',
    ];

    protected function casts(): array
    {
        return [
            'sudah_dibaca' => 'boolean',
            'terkirim_fcm' => 'boolean',
        ];
    }

    public function assignment(): BelongsTo
    {
        return $this->belongsTo(Assignment::class, 'tugas_kelas_id');
    }
}
