<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Badge extends Model
{
    protected $fillable = [
        'code',
        'name',
        'description',
        'icon',
        'requirement_type',
        'requirement_value',
    ];

    protected function casts(): array
    {
        return [
            'requirement_value' => 'integer',
        ];
    }
}
