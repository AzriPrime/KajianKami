<?php

use App\Enums\VerificationStatus;
use App\Models\Organizer;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->withSession(['_token' => 'synthetic-csrf-token'])
        ->withHeader('X-CSRF-TOKEN', 'synthetic-csrf-token');
});

function organizerPayload(array $override = []): array
{
    return array_merge([
        'name' => 'Masjid Data Sintetis',
        'type' => 'masjid',
        'province' => 'Sulawesi Selatan',
        'city' => 'Makassar',
        'address' => 'Alamat uji tanpa identitas nyata',
        'is_contact_public' => false,
    ], $override);
}

it('allows exactly one owner profile and ignores server controlled fields', function () {
    $owner = User::factory()->create();
    $this->actingAs($owner)->post('/admin/organizer', organizerPayload([
        'user_id' => 999,
        'verification_status' => 'verified',
        'slug' => 'paksa-slug',
    ]))->assertRedirect(route('admin.organizer.show'));

    $organizer = Organizer::where('user_id', $owner->id)->firstOrFail();
    expect($organizer->verification_status)->toBe(VerificationStatus::Pending)
        ->and($organizer->slug)->not->toBe('paksa-slug');

    $this->actingAs($owner)->post('/admin/organizer', organizerPayload())->assertForbidden();
    expect(Organizer::count())->toBe(1);
});

it('invalidates approval when protected profile fields change', function () {
    $owner = User::factory()->create();
    $organizer = Organizer::factory()->verified()->create(['user_id' => $owner->id]);

    $this->actingAs($owner)->patch('/admin/organizer', organizerPayload([
        'name' => 'Masjid Nama Baru',
        'latitude' => -5.147665,
        'longitude' => 119.432732,
        'google_maps_url' => 'https://maps.google.com/?q=-5.147665,119.432732',
    ]))->assertRedirect(route('admin.organizer.show'));

    $organizer->refresh();
    expect($organizer->verification_status)->toBe(VerificationStatus::Pending)
        ->and($organizer->verification_submitted_at)->toBeNull()
        ->and($organizer->verified_at)->toBeNull();
});

it('keeps suspended organizer read only', function () {
    $owner = User::factory()->create();
    $organizer = Organizer::factory()->create([
        'user_id' => $owner->id,
        'verification_status' => VerificationStatus::Suspended,
    ]);

    $this->actingAs($owner)->patch('/admin/organizer', organizerPayload())->assertForbidden();
    expect($organizer->fresh()->name)->toBe($organizer->name);
});
