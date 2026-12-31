<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LearningMaterial extends Model
{
    protected $fillable = [
        'grade_level',
        'category',
        'letter',
        'title',
        'content_text',
        'phonetic_hint',
        'example_sentence',
        'order_index',
    ];

    protected function casts(): array
    {
        return [
            'grade_level' => 'integer',
            'order_index' => 'integer',
        ];
    }

    public function practiceLogs(): HasMany
    {
        return $this->hasMany(PracticeLog::class);
    }
}
