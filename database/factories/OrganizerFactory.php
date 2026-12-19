<?php

namespace Database\Factories;

use App\Enums\OrganizerType;
use App\Enums\VerificationStatus;
use App\Models\Organizer;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class OrganizerFactory extends Factory
{
    protected $model = Organizer::class;

    public function definition(): array
    {
        $suffix = Str::lower(Str::random(12));

        return [
            'user_id' => User::factory(),
            'name' => 'Masjid Uji '.$suffix,
            'slug' => 'masjid-uji-'.$suffix,
            'type' => OrganizerType::Masjid->value,
            'province' => 'Sulawesi Selatan',
            'city' => 'Makassar',
            'address' => 'Alamat sintetis untuk pengujian',
            'verification_status' => VerificationStatus::Pending->value,
        ];
    }

    public function verified(): static
    {
        return $this->state(fn () => [
            'verification_status' => VerificationStatus::Verified->value,
            'verification_submitted_at' => now(),
            'verified_at' => now(),
            'ktp_path' => 'synthetic/ktp-test.png',
            'sk_takmir_path' => 'synthetic/sk-test.pdf',
            'latitude' => -5.147665,
            'longitude' => 119.432732,
            'google_maps_url' => 'https://maps.google.com/?q=-5.147665,119.432732',
        ]);
    }
}
