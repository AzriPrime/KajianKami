<?php

namespace Database\Factories;

use App\Enums\ExecutionStatus;
use App\Enums\EventMode;
use App\Enums\ModerationStatus;
use App\Enums\PublicationStatus;
use App\Models\Event;
use App\Models\Organizer;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class EventFactory extends Factory
{
    protected $model = Event::class;

    public function definition(): array
    {
        $suffix = Str::lower(Str::random(12));

        return [
            'organizer_id' => Organizer::factory(),
            'title' => 'Kajian Uji '.$suffix,
            'slug' => 'kajian-uji-'.$suffix,
            'starts_at' => now()->addDay(),
            'mode' => EventMode::Offline->value,
            'venue' => 'Masjid Uji',
            'publication_status' => PublicationStatus::Draft->value,
            'event_status' => ExecutionStatus::Scheduled->value,
            'moderation_status' => ModerationStatus::Visible->value,
        ];
    }

    public function published(): static
    {
        return $this->state(fn () => [
            'publication_status' => PublicationStatus::Published->value,
            'published_at' => now(),
        ]);
    }
}
