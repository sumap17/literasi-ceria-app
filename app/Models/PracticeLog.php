<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PracticeLog extends Model
{
    protected $fillable = [
        'learning_material_id',
        'assignment_id',
        'mode',
        'grade_level',
        'module_type',
        'game_type',
        'target_value',
        'submitted_value',
        'is_correct',
        'stars_earned',
        'feedback_message',
        'practiced_at',
    ];

    protected function casts(): array
    {
        return [
            'grade_level' => 'integer',
            'is_correct' => 'boolean',
            'stars_earned' => 'integer',
            'practiced_at' => 'datetime',
        ];
    }

    public function material(): BelongsTo
    {
        return $this->belongsTo(LearningMaterial::class, 'learning_material_id');
    }

    public function assignment(): BelongsTo
    {
        return $this->belongsTo(Assignment::class);
    }
}
