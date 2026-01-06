<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class KnowledgeSuggestion extends Model
{
    use HasFactory;

    protected $table = 'knowledge_suggestions';

    protected $fillable = [
        'title',
        'knowledge',
        'source',
    ];

    protected $attributes = [
        'source' => 'Manual',
    ];
}
