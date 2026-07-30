<?php

namespace App\Policies;

use App\Models\Application;
use App\Models\User;

class ApplicationPolicy
{
    /**
     * Determine whether the user can view any applications.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('applications.view');
    }

    /**
     * Determine whether the user can view the specific application.
     */
    public function view(User $user, Application $application): bool
    {
        if (! $user->hasPermission('applications.view')) {
            return false;
        }

        if ($user->isSuperAdmin() || $user->hasRole('admin')) {
            return true;
        }

        if ($user->wilaya_id !== null) {
            return (int) $user->wilaya_id === (int) $application->wilaya_id;
        }

        return false;
    }

    /**
     * Determine whether the user can update/review the application.
     */
    public function update(User $user, Application $application): bool
    {
        if (! $user->hasPermission('applications.update')) {
            return false;
        }

        if ($user->isSuperAdmin() || $user->hasRole('admin')) {
            return true;
        }

        if ($user->wilaya_id !== null) {
            return (int) $user->wilaya_id === (int) $application->wilaya_id;
        }

        return false;
    }

    /**
     * Determine whether the user can force state transition override.
     */
    public function override(User $user, Application $application): bool
    {
        return $user->hasPermission('applications.override') &&
            ($user->isSuperAdmin() || $user->hasRole('admin'));
    }
}
