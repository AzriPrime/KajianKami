<?php

use App\Enums\UserRole;
use App\Models\Organizer;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Monolog\Handler\TestHandler;

uses(RefreshDatabase::class);

beforeEach(function () {
    Storage::fake('verification');
    $this->withSession(['_token' => 'synthetic-csrf-token'])
        ->withHeader('X-CSRF-TOKEN', 'synthetic-csrf-token');
});

it('records a reason fingerprint without raw identity-like text for review', function () {
    $reason = 'KTP SINTETIS 1234567890123456';
    $organizer = Organizer::factory()->create([
        'verification_submitted_at' => now(),
        'ktp_path' => 'ktp/synthetic.png',
        'sk_takmir_path' => 'sk/synthetic.pdf',
        'latitude' => -5.147665,
        'longitude' => 119.432732,
        'google_maps_url' => 'https://maps.google.com/?q=-5.147665,119.432732',
    ]);
    Storage::disk('verification')->put('ktp/synthetic.png', 'synthetic');
    Storage::disk('verification')->put('sk/synthetic.pdf', 'synthetic');
    $super = User::factory()->create(['role' => UserRole::SuperAdmin]);
    $handler = new TestHandler();
    Log::getFacadeRoot()->driver()->getLogger()->pushHandler($handler);

    $this->actingAs($super)->patch("/super-admin/organizers/{$organizer->id}/reject", [
        'reason' => $reason,
    ])->assertRedirect();

    $record = collect($handler->getRecords())->first(fn ($item) => $item->message === 'organizer.verification.transition');
    expect($record)->not->toBeNull()
        ->and($record->context['reason_recorded'] ?? null)->toBeTrue()
        ->and(strlen($record->context['reason_fingerprint'] ?? ''))->toBe(64)
        ->and(json_encode($record->context))->not->toContain($reason);
});

it('does not place free-text deactivation reason in logs', function () {
    $reason = 'KTP SINTETIS 1234567890123456';
    $target = User::factory()->create();
    $super = User::factory()->create(['role' => UserRole::SuperAdmin]);
    $handler = new TestHandler();
    Log::getFacadeRoot()->driver()->getLogger()->pushHandler($handler);

    $this->actingAs($super)->patch("/super-admin/users/{$target->id}/status", [
        'is_active' => false,
        'reason' => $reason,
    ])->assertRedirect();

    $record = collect($handler->getRecords())->first(fn ($item) => $item->message === 'organizer.account.status');
    expect($record)->not->toBeNull()
        ->and($record->context['reason_recorded'] ?? null)->toBeTrue()
        ->and(strlen($record->context['reason_fingerprint'] ?? ''))->toBe(64)
        ->and(json_encode($record->context))->not->toContain($reason);
});
