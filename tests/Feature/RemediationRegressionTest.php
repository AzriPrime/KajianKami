<?php

use App\Enums\UserRole;
use App\Enums\VerificationStatus;
use App\Models\Organizer;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

beforeEach(function () {
    Storage::fake('verification');
    $this->withSession(['_token' => 'synthetic-csrf-token'])
        ->withHeader('X-CSRF-TOKEN', 'synthetic-csrf-token');
});

function profileInput(array $extra = []): array
{
    return array_merge([
        'name' => 'Masjid Regresi Sintetis',
        'type' => 'masjid',
        'province' => 'Sulawesi Selatan',
        'city' => 'Makassar',
        'address' => 'Alamat sintetis',
    ], $extra);
}

it('keeps approval for a partial profile patch without protected changes', function () {
    $owner = User::factory()->create();
    $organizer = Organizer::factory()->verified()->create([
        'user_id' => $owner->id,
        'name' => 'Masjid Regresi Sintetis',
        'address' => 'Alamat sintetis',
        'district' => 'Panakkukang',
    ]);

    $this->actingAs($owner)->patch('/admin/organizer', profileInput([
        'description' => 'Deskripsi baru yang tidak terlindungi',
        'latitude' => '-5.1476650',
        'longitude' => '119.4327320',
    ]))->assertRedirect();

    expect($organizer->fresh()->verification_status)->toBe(VerificationStatus::Verified)
        ->and($organizer->district)->toBe('Panakkukang');
});

it('rejects verification submission when referenced evidence is missing', function () {
    $owner = User::factory()->create();
    $organizer = Organizer::factory()->create([
        'user_id' => $owner->id,
        'ktp_path' => 'ktp/missing.png',
        'sk_takmir_path' => 'sk/missing.pdf',
        'latitude' => -5.147665,
        'longitude' => 119.432732,
        'google_maps_url' => 'https://maps.google.com/?q=-5.147665,119.432732',
    ]);

    $this->actingAs($owner)->post('/admin/verification/submit')
        ->assertSessionHasErrors('evidence');
    expect($organizer->fresh()->verification_submitted_at)->toBeNull();

    Storage::disk('verification')->put('ktp/missing.png', 'synthetic');
    $this->actingAs($owner)->post('/admin/verification/submit')
        ->assertSessionHasErrors('evidence');
    expect($organizer->fresh()->verification_submitted_at)->toBeNull();

    Storage::disk('verification')->put('sk/missing.pdf', 'synthetic');
    $this->actingAs($owner)->post('/admin/verification/submit')->assertRedirect();
    expect($organizer->fresh()->verification_submitted_at)->not->toBeNull();
});

it('denies approval and restore when evidence files disappear', function () {
    $owner = User::factory()->create();
    $organizer = Organizer::factory()->create([
        'user_id' => $owner->id,
        'ktp_path' => 'ktp/synthetic.png',
        'sk_takmir_path' => 'sk/synthetic.pdf',
        'latitude' => -5.147665,
        'longitude' => 119.432732,
        'google_maps_url' => 'https://maps.google.com/?q=-5.147665,119.432732',
        'verification_submitted_at' => now(),
    ]);
    Storage::disk('verification')->put('ktp/synthetic.png', 'synthetic');
    $super = User::factory()->create(['role' => UserRole::SuperAdmin]);

    $this->actingAs($super)->patch("/super-admin/organizers/{$organizer->id}/approve")
        ->assertForbidden();
    expect($organizer->fresh()->verification_status)->toBe(VerificationStatus::Pending);

    Storage::disk('verification')->put('sk/synthetic.pdf', 'synthetic');
    $this->actingAs($super)->patch("/super-admin/organizers/{$organizer->id}/approve")
        ->assertRedirect();
    $this->actingAs($super)->patch("/super-admin/organizers/{$organizer->id}/suspend", [
        'reason' => 'Pemeriksaan sintetis',
    ])->assertRedirect();
    Storage::disk('verification')->delete('ktp/synthetic.png');
    $this->actingAs($super)->patch("/super-admin/organizers/{$organizer->id}/restore")
        ->assertForbidden();
    expect($organizer->fresh()->verification_status)->toBe(VerificationStatus::Suspended);
});

it('accepts Google Maps HTTPS URLs and rejects misleading domains', function () {
    foreach ([
        'http://maps.google.com/?q=1,2',
        'https://maps.google.com.evil.test/?q=1,2',
        'https://example.test/maps',
        'not-a-url',
    ] as $url) {
        $owner = User::factory()->create();
        $this->actingAs($owner)->post('/admin/organizer', profileInput([
            'google_maps_url' => $url,
        ]))->assertSessionHasErrors('google_maps_url');
        expect($owner->organizer()->exists())->toBeFalse();
    }

    $owner = User::factory()->create();
    $this->actingAs($owner)->post('/admin/organizer', profileInput([
        'google_maps_url' => 'https://www.google.com/maps/place/Makassar',
    ]))->assertRedirect();
});

it('rejects a misleading location during verification resubmission', function () {
    $owner = User::factory()->create();
    $organizer = Organizer::factory()->create(['user_id' => $owner->id]);

    $this->actingAs($owner)->post('/admin/verification/submit', [
        'google_maps_url' => 'https://maps.google.com@evil.test/maps',
    ])->assertSessionHasErrors('google_maps_url');
    expect($organizer->fresh()->verification_submitted_at)->toBeNull();
});
