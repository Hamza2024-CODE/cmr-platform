<?php

namespace App\Services;

use App\Enums\SecurityEventSeverity;
use App\Models\SecurityEvent;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Str;

class SecurityEventService
{
    /**
     * Record a security event with severity and structured logs.
     */
    public static function logEvent(
        SecurityEventSeverity $severity,
        string $eventCode,
        ?array $details = null,
        ?int $actorId = null
    ): SecurityEvent {
        $requestId = Request::header('X-Request-ID') ?? (string) Str::uuid();
        $actorId = $actorId ?? Auth::id();

        $event = SecurityEvent::create([
            'request_id' => $requestId,
            'severity' => $severity->value,
            'event_code' => $eventCode,
            'actor_id' => $actorId,
            'ip_address' => Request::ip() ?? '127.0.0.1',
            'user_agent' => Request::userAgent(),
            'details_json' => $details,
        ]);

        // Log to application log stack for SIEM integration if HIGH or CRITICAL
        if (in_array($severity, [SecurityEventSeverity::HIGH, SecurityEventSeverity::CRITICAL], true)) {
            Log::alert("SECURITY EVENT [{$severity->value}]: {$eventCode}", [
                'event_id' => $event->id,
                'request_id' => $requestId,
                'actor_id' => $actorId,
                'ip' => Request::ip(),
                'details' => $details,
            ]);
        }

        return $event;
    }
}
