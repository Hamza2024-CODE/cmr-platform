<?php

namespace App\Services;

use App\DTOs\ApplicantData;
use App\Models\Applicant;
use App\Support\NinNormalizer;

class ApplicantService
{
    /**
     * Find existing applicant by NIN HMAC hash or Phone or create new encrypted record.
     */
    public function findOrCreateApplicant(ApplicantData $dto): Applicant
    {
        $ninHmac = $dto->ninHmac ?? NinNormalizer::computeHmac($dto->nin);

        // 1. Search by NIN HMAC (Primary Unique Identifier)
        $applicant = Applicant::where('nin_hmac', $ninHmac)->first();

        // 2. If not found by NIN, search by Phone to prevent IntegrityConstraintViolation duplicate phone error
        if (!$applicant && !empty($dto->phone)) {
            $rawPhone = preg_replace('/[^0-9]/', '', $dto->phone);
            $shortPhone = strlen($rawPhone) > 9 ? substr($rawPhone, -9) : $rawPhone;

            $applicant = Applicant::where('phone', $dto->phone)
                ->orWhere('phone', 'like', '%' . $shortPhone)
                ->first();
        }

        if ($applicant) {
            // Update contact details and bio data if modified
            $applicant->update([
                'nin_hmac'      => $ninHmac,
                'nin_encrypted' => $dto->nin,
                'nin_last4'     => $dto->ninLast4 ?? NinNormalizer::extractLast4($dto->nin),
                'nom_ar'        => $dto->nomAr ?? $applicant->nom_ar,
                'prenom_ar'     => $dto->prenomAr ?? $applicant->prenom_ar,
                'nom_fr'        => $dto->nomFr ?? $applicant->nom_fr,
                'prenom_fr'     => $dto->prenomFr ?? $applicant->prenom_fr,
                'date_of_birth' => $dto->dateOfBirth ?? $applicant->date_of_birth,
                'gender'        => $dto->gender ?? $applicant->gender,
                'phone'         => $dto->phone,
                'email'         => $dto->email,
            ]);
            return $applicant;
        }

        return Applicant::create([
            'public_id' => $dto->publicId,
            'nin_hmac' => $ninHmac,
            'nin_encrypted' => $dto->nin,
            'nin_last4' => $dto->ninLast4 ?? NinNormalizer::extractLast4($dto->nin),
            'nom_ar' => $dto->nomAr,
            'prenom_ar' => $dto->prenomAr,
            'nom_fr' => $dto->nomFr,
            'prenom_fr' => $dto->prenomFr,
            'date_of_birth' => $dto->dateOfBirth,
            'gender' => $dto->gender,
            'phone' => $dto->phone,
            'email' => $dto->email,
            'encryption_key_version' => (int) config('san3a.encryption_key_version', 1),
        ]);
    }
}
