<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Assignment extends Model
{
    protected $fillable = [
        'teacher_id',
        'grade_level',
        'title',
        'description',
        'target_letters',
        'module_type',
        'target_count',
        'completed_count',
        'due_date',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'grade_level' => 'integer',
            'target_count' => 'integer',
            'completed_count' => 'integer',
            'due_date' => 'date',
        ];
    }

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(AppNotification::class);
    }

    public function progressPercent(): int
    {
        if ($this->target_count <= 0) {
            return 0;
        }

        return (int) min(100, round(($this->completed_count / $this->target_count) * 100));
    }

    public function isOverdue(): bool
    {
        return $this->status !== 'selesai'
            && $this->due_date !== null
            && $this->due_date->isPast();
    }
}
