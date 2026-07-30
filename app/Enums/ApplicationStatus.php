<?php

namespace App\Enums;

enum ApplicationStatus: string
{
    case PENDING = 'pending';
    case UNDER_REVIEW = 'under_review';
    case ACCEPTED = 'accepted';
    case REJECTED = 'rejected';
    case ASSIGNED = 'assigned';
    case CANCELLED = 'cancelled';

    public function labelAr(): string
    {
        return match ($this) {
            self::PENDING => 'قيد الانتظار والمعالجة',
            self::UNDER_REVIEW => 'قيد الدراسة والتدقيق',
            self::ACCEPTED => 'مقبول مبدئياً',
            self::REJECTED => 'مرفوض',
            self::ASSIGNED => 'تم التوجيه والإسناد',
            self::CANCELLED => 'ملغى',
        };
    }

    public function labelFr(): string
    {
        return match ($this) {
            self::PENDING => 'En attente',
            self::UNDER_REVIEW => 'En cours d\'examen',
            self::ACCEPTED => 'Accepté',
            self::REJECTED => 'Refusé',
            self::ASSIGNED => 'Orienté et Affecté',
            self::CANCELLED => 'Annulé',
        };
    }
}
