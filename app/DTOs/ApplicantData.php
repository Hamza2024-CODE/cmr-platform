<?php

namespace App\DTOs;

use App\Support\NinNormalizer;
use App\Support\PhoneNormalizer;
use Illuminate\Support\Str;

class ApplicantData
{
    public function __construct(
        public readonly string $nomAr,
        public readonly string $prenomAr,
        public readonly string $nomFr,
        public readonly string $prenomFr,
        public readonly string $nin,
        public readonly string $dateOfBirth,
        public readonly string $gender,
        public readonly string $phone,
        public readonly string $email,
        public readonly ?string $publicId = null,
        public readonly ?string $ninHmac = null,
        public readonly ?string $ninLast4 = null
    ) {}

    public static function fromArray(array $data): self
    {
        $rawNin = $data['nin'];
        $normalizedPhone = PhoneNormalizer::normalize($data['phone']);

        return new self(
            nomAr: trim($data['nom_ar']),
            prenomAr: trim($data['prenom_ar']),
            nomFr: trim($data['nom_fr']),
            prenomFr: trim($data['prenom_fr']),
            nin: $rawNin,
            dateOfBirth: $data['date_of_birth'],
            gender: strtoupper($data['gender']),
            phone: $normalizedPhone,
            email: strtolower(trim($data['email'])),
            publicId: $data['public_id'] ?? (string) Str::uuid(),
            ninHmac: NinNormalizer::computeHmac($rawNin),
            ninLast4: NinNormalizer::extractLast4($rawNin)
        );
    }
}
