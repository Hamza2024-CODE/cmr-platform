<?php

namespace App\Models\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;
use Illuminate\Support\Facades\Auth;

/**
 * WilayaScope — Automatically restricts Eloquent queries to the
 * authenticated user's assigned Wilaya. SuperAdmins and Admins
 * have no scope restriction. This scope NEVER replaces Policies.
 */
class WilayaScope implements Scope
{
    public function apply(Builder $builder, Model $model): void
    {
        $user = Auth::user();

        if (! $user) {
            return;
        }

        // SuperAdmin and Admin see all wilayas
        if ($user->hasRole('super_admin') || $user->hasRole('admin')) {
            return;
        }

        // Wilaya Manager, Institution Manager, Registration Officer
        if ($user->wilaya_id !== null) {
            $builder->where($model->getTable() . '.wilaya_id', $user->wilaya_id);
        }
    }
}
