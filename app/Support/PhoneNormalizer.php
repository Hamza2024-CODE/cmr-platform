<?php

namespace App\Support;

class PhoneNormalizer
{
    /**
     * Normalize Algerian phone number to standard format (+213XXXXXXXXX).
     */
    public static function normalize(string $phone): string
    {
        $cleaned = preg_replace('/[^0-9]/', '', trim($phone));

        if (str_starts_with($cleaned, '213')) {
            return '+' . $cleaned;
        }

        if (str_starts_with($cleaned, '0') && strlen($cleaned) === 10) {
            return '+213' . substr($cleaned, 1);
        }

        return '+' . $cleaned;
    }
}
