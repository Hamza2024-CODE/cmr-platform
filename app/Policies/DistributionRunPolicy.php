<?php

namespace App\Policies;

use App\Models\DistributionRun;
use App\Models\User;

class DistributionRunPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('distribution.view');
    }

    public function view(User $user, DistributionRun $run): bool
    {
        return $user->hasPermission('distribution.view');
    }

    public function execute(User $user): bool
    {
        return $user->hasPermission('distribution.execute') &&
            ($user->isSuperAdmin() || $user->hasRole('admin'));
    }

    public function rollback(User $user, DistributionRun $run): bool
    {
        return $user->hasPermission('distribution.rollback') &&
            ($user->isSuperAdmin() || $user->hasRole('admin'));
    }
}
