<?php

namespace App\Services;

use App\Enums\OtpPurpose;
use App\Enums\SecurityEventSeverity;
use App\Models\OtpVerification;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Request;
use RuntimeException;

class OtpService
{
    /**
     * Generate a purpose-bound 6-digit OTP code.
     */
    public function generateOtp(string $destination, OtpPurpose $purpose): string
    {
        $destinationHash = hash('sha256', strtolower(trim($destination)));

        // Cooldown check (prevent spamming within 60 seconds)
        $recent = OtpVerification::where('destination_hash', $destinationHash)
            ->where('purpose', $purpose->value)
            ->where('created_at', '>=', now()->subSeconds((int) config('san3a.otp.cooldown_seconds', 60)))
            ->first();

        if ($recent) {
            throw new RuntimeException(__('يرجى الانتظار دقيقة واحدة قبل طلب رمز جديد.'));
        }

        // In local/testing mode, we generate 123456 or a random 6-digit code
        $code = app()->environment(['local', 'testing']) ? '123456' : str_pad((string) random_int(100000, 999999), 6, '0', STR_PAD_LEFT);

        OtpVerification::create([
            'destination_hash' => $destinationHash,
            'code_hash' => Hash::make($code),
            'purpose' => $purpose->value,
            'attempts' => 0,
            'max_attempts' => (int) config('san3a.otp.max_attempts', 5),
            'expires_at' => now()->addMinutes((int) config('san3a.otp.expiry_minutes', 10)),
            'request_ip' => Request::ip() ?? '127.0.0.1',
            'user_agent_hash' => hash('sha256', Request::userAgent() ?? ''),
        ]);

        return $code;
    }

    /**
     * Verify and consume an OTP code.
     */
    public function verifyOtp(string $destination, string $code, OtpPurpose $purpose): bool
    {
        $destinationHash = hash('sha256', strtolower(trim($destination)));

        $otp = OtpVerification::where('destination_hash', $destinationHash)
            ->where('purpose', $purpose->value)
            ->whereNull('consumed_at')
            ->where('expires_at', '>', now())
            ->latest('id')
            ->first();

        if (! $otp) {
            SecurityEventService::logEvent(
                severity: SecurityEventSeverity::MEDIUM,
                eventCode: 'OTP_EXPIRED_OR_NOT_FOUND',
                details: ['destination_hash' => $destinationHash, 'purpose' => $purpose->value]
            );
            return false;
        }

        if ($otp->attempts >= $otp->max_attempts) {
            SecurityEventService::logEvent(
                severity: SecurityEventSeverity::HIGH,
                eventCode: 'OTP_MAX_ATTEMPTS_EXCEEDED',
                details: ['destination_hash' => $destinationHash, 'attempts' => $otp->attempts]
            );
            throw new RuntimeException(__('تجاوزت الحد الأقصى للمحاولات الخاطئة. يرجى طلب رمز جديد.'));
        }

        // Timing safe hash verification
        if (! Hash::check($code, $otp->code_hash)) {
            $otp->increment('attempts');

            SecurityEventService::logEvent(
                severity: SecurityEventSeverity::LOW,
                eventCode: 'OTP_FAILED_ATTEMPT',
                details: ['destination_hash' => $destinationHash, 'attempts' => $otp->attempts + 1]
            );
            return false;
        }

        // Valid OTP -> Mark verified & consumed
        $otp->update([
            'verified_at' => now(),
            'consumed_at' => now(),
        ]);

        return true;
    }
}
