<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Knowledge extends Model
{
    use HasFactory;

    protected $table = 'knowledge';

    protected $fillable = [
        'title',
        'knowledge',
        'source',
        'is_published',
    ];

    protected $attributes = [
        'source' => 'Manual',
        'is_published' => false,
    ];

    protected $casts = [
        'is_published' => 'boolean',
    ];
}
