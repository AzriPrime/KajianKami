<?php

use App\Enums\UserRole;
use App\Enums\VerificationStatus;
use App\Models\Organizer;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

beforeEach(function () {
    Storage::fake('verification');
    $this->withSession(['_token' => 'synthetic-csrf-token'])
        ->withHeader('X-CSRF-TOKEN', 'synthetic-csrf-token');
});

function syntheticEvidence(): array
{
    return [
        'ktp' => UploadedFile::fake()->create('ktp-synthetic.png', 1, 'image/png'),
        'sk_takmir' => UploadedFile::fake()->create('sk-synthetic.png', 1, 'image/png'),
        'latitude' => -5.147665,
        'longitude' => 119.432732,
        'google_maps_url' => 'https://maps.google.com/?q=-5.147665,119.432732',
    ];
}

it('requires complete evidence and queues only submitted profiles', function () {
    $owner = User::factory()->create();
    $organizer = Organizer::factory()->create(['user_id' => $owner->id]);
    $this->actingAs($owner)->post('/admin/verification/submit', [])->assertSessionHasErrors('evidence');
    expect($organizer->fresh()->verification_submitted_at)->toBeNull();

    $this->actingAs($owner)->post('/admin/verification/submit', syntheticEvidence())
        ->assertRedirect(route('admin.verification.show'));
    $organizer->refresh();
    expect($organizer->verification_status)->toBe(VerificationStatus::Pending)
        ->and($organizer->verification_submitted_at)->not->toBeNull();
    Storage::disk('verification')->assertExists($organizer->ktp_path);
    Storage::disk('verification')->assertExists($organizer->sk_takmir_path);

    $super = User::factory()->create(['role' => UserRole::SuperAdmin]);
    $this->actingAs($super)->get('/super-admin/organizers')->assertOk()->assertSee($organizer->name);
});

it('restricts private documents and review transitions to the correct actor', function () {
    $owner = User::factory()->create();
    $organizer = Organizer::factory()->create(['user_id' => $owner->id]);
    $this->actingAs($owner)->post('/admin/verification/submit', syntheticEvidence())->assertRedirect();
    $organizer->refresh();

    $response = $this->actingAs($owner)->get('/admin/verification/documents/ktp')->assertOk();
    expect($response->headers->get('Cache-Control'))->toContain('private')->toContain('no-store');
    $this->actingAs($owner)->patch('/super-admin/organizers/'.$organizer->id.'/approve')->assertForbidden();
    $this->actingAs(User::factory()->create())->get('/admin/verification/documents/ktp')->assertNotFound();

    $super = User::factory()->create(['role' => UserRole::SuperAdmin]);
    $this->actingAs($super)->get('/super-admin/organizers/'.$organizer->id.'/documents/ktp')->assertOk();
    $this->actingAs($super)->patch('/super-admin/organizers/'.$organizer->id.'/approve')->assertRedirect();
    expect($organizer->fresh()->verification_status)->toBe(VerificationStatus::Verified);
    $this->actingAs($super)->patch('/super-admin/organizers/'.$organizer->id.'/approve')->assertForbidden();
});

it('requires reasons for rejection and suspension', function () {
    $owner = User::factory()->create();
    $organizer = Organizer::factory()->create(['user_id' => $owner->id]);
    $this->actingAs($owner)->post('/admin/verification/submit', syntheticEvidence())->assertRedirect();

    $super = User::factory()->create(['role' => UserRole::SuperAdmin]);
    $this->actingAs($super)->patch('/super-admin/organizers/'.$organizer->id.'/reject')->assertSessionHasErrors('reason');
    $this->actingAs($super)->patch('/super-admin/organizers/'.$organizer->id.'/reject', ['reason' => 'Bukti tidak jelas'])->assertRedirect();
    expect($organizer->fresh()->verification_status)->toBe(VerificationStatus::Rejected);

    $this->actingAs($owner)->post('/admin/verification/submit')->assertRedirect();
    $this->actingAs($super)->patch('/super-admin/organizers/'.$organizer->id.'/approve')->assertRedirect();
    $this->actingAs($super)->patch('/super-admin/organizers/'.$organizer->id.'/suspend')->assertSessionHasErrors('reason');
    $this->actingAs($super)->patch('/super-admin/organizers/'.$organizer->id.'/suspend', ['reason' => 'Perlu pemeriksaan ulang'])->assertRedirect();
    expect($organizer->fresh()->verification_status)->toBe(VerificationStatus::Suspended);
    $this->actingAs($super)->patch('/super-admin/organizers/'.$organizer->id.'/restore')->assertRedirect();
    expect($organizer->fresh()->verification_status)->toBe(VerificationStatus::Verified);
});

it('allows demo accounts and uses built-in verification documents only', function () {
    config(['demo.enabled' => true]);
    $this->get('/login')->assertOk();
    $this->get('/register')->assertOk();
    $owner = User::factory()->create();
    $org = Organizer::factory()->create(['user_id' => $owner->id]);
    $this->actingAs($owner)->post('/admin/verification/submit', syntheticEvidence())->assertStatus(422);
    $this->post('/admin/verification/submit', ['google_maps_url' => syntheticEvidence()['google_maps_url']])
        ->assertRedirect(route('admin.verification.show'));
    $org->refresh();
    foreach ([$org->ktp_path, $org->sk_takmir_path] as $path) {
        expect(Storage::disk('verification')->get($path))->toContain('SIMULASI KAJIANKAMI');
    }
});
