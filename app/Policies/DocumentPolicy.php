<?php

namespace App\Policies;

use App\Models\Child;
use App\Models\Document;
use App\Models\SafeguardingRecord;
use App\Models\User;

class DocumentPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    public function view(User $user, Document $document): bool
    {
        if ($user->isProgrammeStaff()) {
            return $document->documentable_type !== SafeguardingRecord::class || $user->isAdmin();
        }

        if ($document->uploaded_by === $user->id) {
            return true;
        }

        if ($document->documentable_type === SafeguardingRecord::class) {
            return false;
        }

        if ($document->documentable_type === Child::class) {
            $childId = (int) $document->documentable_id;

            if ($user->isBeneficiary() && $user->beneficiaryChild?->id === $childId) {
                return true;
            }

            if ($user->isSponsor()) {
                return $user->sponsorships()
                    ->where('child_id', $childId)
                    ->where('status', 'active')
                    ->exists();
            }
        }

        return false;
    }

    public function create(User $user): bool
    {
        return $user->isAdmin() || $user->allows('documents.view_own');
    }

    public function delete(User $user, Document $document): bool
    {
        return $user->isAdmin() || $document->uploaded_by === $user->id;
    }

    public function download(User $user, Document $document): bool
    {
        return $this->view($user, $document);
    }
}
