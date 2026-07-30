<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IdempotencyKey extends Model
{
    use HasFactory;

    protected $fillable = [
        'actor_id',
        'key_hash',
        'route_hash',
        'method',
        'request_hash',
        'response_status',
        'response_payload_encrypted',
        'locked_at',
        'expires_at',
    ];

    protected $casts = [
        'locked_at' => 'datetime',
        'expires_at' => 'datetime',
        'response_status' => 'integer',
    ];
}
