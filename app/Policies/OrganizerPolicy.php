<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Enums\VerificationStatus;
use App\Models\Organizer;
use App\Models\User;

class OrganizerPolicy
{
    public function create(User $user): bool
    {
        return $user->is_active
            && $user->hasVerifiedEmail()
            && $user->role === UserRole::OrganizerAdmin
            && ! $user->organizer()->exists();
    }

    public function view(User $user, Organizer $organizer): bool
    {
        return $user->is_active && (
            ($user->role === UserRole::OrganizerAdmin && $organizer->user_id === $user->id)
            || $user->role === UserRole::SuperAdmin
        );
    }

    public function update(User $user, Organizer $organizer): bool
    {
        return $this->view($user, $organizer)
            && $user->role === UserRole::OrganizerAdmin
            && $organizer->verification_status !== VerificationStatus::Suspended;
    }

    public function submitVerification(User $user, Organizer $organizer): bool
    {
        return $this->update($user, $organizer)
            && in_array($organizer->verification_status, [VerificationStatus::Pending, VerificationStatus::Rejected], true)
            && $organizer->verification_submitted_at === null;
    }
}
