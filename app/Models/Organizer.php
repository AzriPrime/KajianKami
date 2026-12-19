<?php

namespace App\Models;

use App\Enums\VerificationStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Organizer extends Model
{
    use HasFactory;

    protected $guarded = ['*'];

    protected function casts(): array
    {
        return [
            'is_contact_public' => 'boolean',
            'latitude' => 'decimal:6',
            'longitude' => 'decimal:6',
            'verification_status' => VerificationStatus::class,
            'verification_submitted_at' => 'datetime',
            'verified_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function events(): HasMany
    {
        return $this->hasMany(Event::class);
    }

    public function scopePublicEligible(Builder $query): Builder
    {
        return $query->where('verification_status', VerificationStatus::Verified->value)
            ->whereHas('user', fn (Builder $users) => $users->where('is_active', true));
    }
}
