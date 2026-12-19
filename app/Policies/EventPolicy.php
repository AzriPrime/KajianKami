<?php

namespace App\Policies;

use App\Enums\PublicationStatus;
use App\Enums\ExecutionStatus;
use App\Enums\UserRole;
use App\Enums\VerificationStatus;
use App\Models\Event;
use App\Models\User;

class EventPolicy
{
    public function create(User $user): bool
    {
        $organizer = $user->organizer()->first();

        return $user->is_active && $user->hasVerifiedEmail()
            && $user->role === UserRole::OrganizerAdmin
            && $organizer !== null
            && $organizer->verification_status !== VerificationStatus::Suspended;
    }

    public function view(User $user, Event $event): bool
    {
        return $user->is_active && $user->role === UserRole::OrganizerAdmin
            && $event->organizer->user_id === $user->id;
    }

    public function update(User $user, Event $event): bool
    {
        return $this->view($user, $event)
            && $event->organizer->verification_status !== VerificationStatus::Suspended
            && ($event->organizer->verification_status === VerificationStatus::Verified
                || $event->publication_status === PublicationStatus::Draft);
    }

    public function delete(User $user, Event $event): bool
    {
        return $this->update($user, $event);
    }

    public function publish(User $user, Event $event): bool
    {
        return $this->update($user, $event)
            && $event->organizer->verification_status === VerificationStatus::Verified
            && $event->publication_status === PublicationStatus::Draft;
    }

    public function unpublish(User $user, Event $event): bool
    {
        return $this->update($user, $event)
            && $event->organizer->verification_status === VerificationStatus::Verified
            && $event->publication_status === PublicationStatus::Published;
    }

    public function changeStatus(User $user, Event $event): bool
    {
        return $this->update($user, $event)
            && in_array($event->event_status, [ExecutionStatus::Scheduled, ExecutionStatus::Postponed], true);
    }
}
