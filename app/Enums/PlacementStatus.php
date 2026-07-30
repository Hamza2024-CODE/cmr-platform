<?php

namespace App\Enums;

enum PlacementStatus: string
{
    case PROVISIONAL = 'provisional';
    case CONFIRMED = 'confirmed';
    case CANCELLED = 'cancelled';
}
