<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class ApiKey extends Model
{
    use HasFactory;

    protected static function booted(): void
    {
        static::creating(function (self $apiKey): void {
            if (empty($apiKey->api_key)) {
                $apiKey->api_key = Str::random(40);
            }
        });
    }

    protected $table = 'api_keys';

    protected $fillable = [
        'name',
        'api_key',
        'is_active',
        'last_used_at',
        'expires_at',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'last_used_at' => 'datetime',
        'expires_at' => 'datetime',
    ];
}
