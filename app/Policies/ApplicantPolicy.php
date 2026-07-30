<?php

namespace App\Policies;

use App\Models\Applicant;
use App\Models\User;

class ApplicantPolicy
{
    public function view(User $user, Applicant $applicant): bool
    {
        if (! $user->hasPermission('applicants.view')) {
            return false;
        }

        if ($user->isSuperAdmin() || $user->hasRole('admin')) {
            return true;
        }

        if ($user->wilaya_id !== null) {
            return $applicant->applications()->where('wilaya_id', $user->wilaya_id)->exists();
        }

        return false;
    }

    public function viewNin(User $user, Applicant $applicant): bool
    {
        return $this->view($user, $applicant) && $user->hasPermission('applicants.view_nin');
    }
}
