<?php

namespace App\Models;

use App\Enums\SecurityEventSeverity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SecurityEvent extends Model
{
    use HasFactory;

    public $timestamps = false;
    const CREATED_AT = 'created_at';
    const UPDATED_AT = null;

    protected $fillable = [
        'request_id', 'severity', 'event_code',
        'actor_id', 'ip_address', 'user_agent', 'details_json',
    ];

    protected $casts = [
        'severity' => SecurityEventSeverity::class,
        'details_json' => 'array',
        'created_at' => 'datetime',
    ];

    public function scopeBySeverity($query, SecurityEventSeverity $severity)
    {
        return $query->where('severity', $severity->value);
    }

    public function scopeHighPriority($query)
    {
        return $query->whereIn('severity', [
            SecurityEventSeverity::HIGH->value,
            SecurityEventSeverity::CRITICAL->value,
        ]);
    }
}
