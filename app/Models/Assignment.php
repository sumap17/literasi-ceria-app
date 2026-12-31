<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Assignment extends Model
{
    protected $table = 'tugas_kelas';

    protected $fillable = [
        'kelas_id',
        'guru_id',
        'tingkat_kelas',
        'judul',
        'deskripsi',
        'huruf_target',
        'jenis_modul',
        'jumlah_target',
        'jumlah_selesai',
        'batas_waktu',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'tingkat_kelas' => 'integer',
            'jumlah_target' => 'integer',
            'jumlah_selesai' => 'integer',
            'batas_waktu' => 'date',
        ];
    }

    public function kelas(): BelongsTo
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'guru_id');
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(AppNotification::class, 'tugas_kelas_id');
    }

    public function progressPercent(): int
    {
        if ($this->jumlah_target <= 0) {
            return 0;
        }

        return (int) min(100, round(($this->jumlah_selesai / $this->jumlah_target) * 100));
    }

    public function isOverdue(): bool
    {
        return $this->status !== 'selesai'
            && $this->batas_waktu !== null
            && $this->batas_waktu->isPast();
    }

    public function statusLabel(): string
    {
        if ($this->status === 'selesai') {
            return 'Selesai';
        }

        if ($this->status === 'terlambat' || $this->isOverdue()) {
            return 'Terlambat';
        }

        return 'Belum Dikerjakan';
    }
}
