<?php

namespace App\Services;

use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Str;

class AuditLogger
{
    protected static array $sensitiveKeys = [
        'nin', 'nin_encrypted', 'nin_hmac', 'password',
        'password_confirmation', 'token', 'secret',
        'api_key', 'verification_token_hash', 'code_hash',
    ];

    /**
     * Record an audit log entry with PII redaction.
     */
    public static function log(
        string $action,
        string $entityType,
        ?int $entityId = null,
        ?array $oldValues = null,
        ?array $newValues = null
    ): AuditLog {
        $requestId = Request::header('X-Request-ID') ?? (string) Str::uuid();

        return AuditLog::create([
            'event_uuid' => (string) Str::uuid(),
            'request_id' => $requestId,
            'actor_id' => Auth::id(),
            'action' => $action,
            'entity_type' => $entityType,
            'entity_id' => $entityId,
            'old_values_json' => $oldValues ? static::redactSensitiveData($oldValues) : null,
            'new_values_json' => $newValues ? static::redactSensitiveData($newValues) : null,
            'ip_address' => Request::ip(),
            'user_agent' => Request::userAgent(),
        ]);
    }

    /**
     * Recursively redact sensitive PII fields.
     */
    protected static function redactSensitiveData(array $data): array
    {
        foreach ($data as $key => $value) {
            if (is_array($value)) {
                $data[$key] = static::redactSensitiveData($value);
            } elseif (in_array(strtolower($key), static::$sensitiveKeys, true)) {
                $data[$key] = '[REDACTED]';
            }
        }
        return $data;
    }
}
