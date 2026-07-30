<?php

namespace App\Support;

class NinNormalizer
{
    /**
     * Normalize raw NIN input by trimming and removing spaces/dashes.
     */
    public static function normalize(string $nin): string
    {
        return preg_replace('/[^0-9]/', '', trim($nin));
    }

    /**
     * Compute HMAC SHA-256 hash using server environment secret key.
     */
    public static function computeHmac(string $nin): string
    {
        $normalized = static::normalize($nin);
        $secret = config('san3a.nin_hmac_secret');

        return hash_hmac('sha256', $normalized, $secret);
    }

    /**
     * Extract last 4 digits of NIN for masked UI display.
     */
    public static function extractLast4(string $nin): string
    {
        $normalized = static::normalize($nin);
        return substr($normalized, -4);
    }

    /**
     * Validate 18-digit Algerian NIN format.
     */
    public static function isValid(string $nin): bool
    {
        $normalized = static::normalize($nin);
        return strlen($normalized) === 18 && is_numeric($normalized);
    }
}
