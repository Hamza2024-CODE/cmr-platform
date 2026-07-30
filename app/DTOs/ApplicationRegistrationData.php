<?php

namespace App\DTOs;

class ApplicationRegistrationData
{
    public function __construct(
        public readonly int $registrationCampaignId,
        public readonly int $wilayaId,
        public readonly int $specialiteId,
        public readonly int $institutionId,
        public readonly ?string $idempotencyKey = null
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            registrationCampaignId: (int) $data['registration_campaign_id'],
            wilayaId: (int) $data['wilaya_id'],
            specialiteId: (int) $data['specialite_id'],
            institutionId: (int) $data['institution_id'],
            idempotencyKey: $data['idempotency_key'] ?? null
        );
    }
}
