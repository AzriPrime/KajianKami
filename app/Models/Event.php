<?php

namespace App\Models;

use App\Enums\ExecutionStatus;
use App\Enums\ModerationStatus;
use App\Enums\PublicationStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Event extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = ['*'];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'published_at' => 'datetime',
            'moderated_at' => 'datetime',
            'is_contact_public' => 'boolean',
            'latitude' => 'decimal:6',
            'longitude' => 'decimal:6',
            'publication_status' => PublicationStatus::class,
            'event_status' => ExecutionStatus::class,
            'moderation_status' => ModerationStatus::class,
        ];
    }

    public function organizer(): BelongsTo
    {
        return $this->belongsTo(Organizer::class);
    }

    public function moderator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'moderated_by');
    }

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class, 'event_categories');
    }

    public function scopePublicEligible(Builder $query): Builder
    {
        return $query->where('publication_status', PublicationStatus::Published->value)
            ->where('moderation_status', ModerationStatus::Visible->value)
            ->whereHas('organizer', fn (Builder $organizers) => $organizers->publicEligible());
    }

    public function scopeUpcoming(Builder $query): Builder
    {
        return $query->where('event_status', ExecutionStatus::Scheduled->value)
            ->where('starts_at', '>=', now());
    }

    public function scopeArchive(Builder $query): Builder
    {
        return $query->where(function (Builder $events) {
            $events->where('event_status', ExecutionStatus::Scheduled->value)
                ->where('starts_at', '<', now())
                ->orWhereIn('event_status', [ExecutionStatus::Completed->value, ExecutionStatus::Canceled->value]);
        });
    }

    public function publicStatusLabel(): string
    {
        return match ($this->event_status) {
            ExecutionStatus::Scheduled => $this->starts_at->isPast() ? 'Arsip' : 'Akan datang',
            ExecutionStatus::Postponed => 'Ditunda',
            ExecutionStatus::Canceled => 'Dibatalkan',
            ExecutionStatus::Completed => 'Selesai',
        };
    }
}
