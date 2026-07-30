<?php

namespace App\Services;

use App\Models\Application;
use Illuminate\Support\Facades\URL;

class CertificatePdfService
{
    /**
     * Generate signed payload and HTML content for Candidate Registration Certificate.
     */
    public function generateCertificate(Application $application): array
    {
        $signaturePayload = implode('|', [
            $application->tracking_number,
            $application->public_id,
            $application->applicant->nin_hmac,
            $application->created_at->timestamp,
        ]);

        $signature = hash_hmac('sha256', $signaturePayload, config('app.key'));

        $verificationUrl = URL::signedRoute('portal.track', [
            'tracking_number' => $application->tracking_number,
            'sig' => substr($signature, 0, 16),
        ]);

        return [
            'application' => $application,
            'signature' => $signature,
            'verification_url' => $verificationUrl,
            'generated_at' => now()->format('Y-m-d H:i:s'),
        ];
    }
}
