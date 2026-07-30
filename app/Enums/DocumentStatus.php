<?php

namespace App\Enums;

enum DocumentStatus: string
{
    case PENDING = 'pending';
    case QUARANTINE = 'quarantine';
    case APPROVED = 'approved';
    case REJECTED = 'rejected';
}
