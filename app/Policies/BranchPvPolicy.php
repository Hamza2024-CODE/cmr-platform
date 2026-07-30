<?php

namespace App\Policies;

use App\Models\Branch;
use App\Models\BranchOpeningPv;
use App\Models\User;

class BranchPvPolicy
{
    /**
     * Determine whether the user can view any branch PVs.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can view/print the specific branch PV.
     */
    public function view(User $user, BranchOpeningPv $pv): bool
    {
        if ($user->wilaya_id === null) {
            return true;
        }

        return (int) $pv->wilaya_id === (int) $user->wilaya_id;
    }

    /**
     * Determine whether the user can create a PV for a given branch.
     */
    public function create(User $user, Branch $branch): bool
    {
        if ($user->wilaya_id === null) {
            return true;
        }

        return (int) $branch->institution->wilaya_id === (int) $user->wilaya_id;
    }
}
