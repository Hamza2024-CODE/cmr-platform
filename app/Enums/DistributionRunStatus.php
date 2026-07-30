<?php

namespace App\Enums;

enum DistributionRunStatus: string
{
    case DRAFT = 'draft';
    case RUNNING = 'running';
    case COMPLETED = 'completed';
    case ROLLED_BACK = 'rolled_back';
    case FAILED = 'failed';
}
