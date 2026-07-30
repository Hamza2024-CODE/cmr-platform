<?php

namespace App\Policies;

use App\Models\Document;
use App\Models\User;

class DocumentPolicy
{
    public function view(User $user, Document $document): bool
    {
        if (! $user->hasPermission('documents.view')) {
            return false;
        }

        if ($user->isSuperAdmin() || $user->hasRole('admin')) {
            return true;
        }

        if ($user->wilaya_id !== null) {
            return (int) $user->wilaya_id === (int) $document->application->wilaya_id;
        }

        return false;
    }

    public function download(User $user, Document $document): bool
    {
        return $this->view($user, $document) && $user->hasPermission('documents.download');
    }

    public function verify(User $user, Document $document): bool
    {
        return $this->view($user, $document) && $user->hasPermission('documents.verify');
    }
}
