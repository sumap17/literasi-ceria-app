<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Badge extends Model
{
    protected $table = 'lencana';

    protected $fillable = [
        'kode',
        'nama',
        'deskripsi',
        'ikon',
        'jenis_syarat',
        'nilai_syarat',
    ];

    protected function casts(): array
    {
        return [
            'nilai_syarat' => 'integer',
        ];
    }
}
