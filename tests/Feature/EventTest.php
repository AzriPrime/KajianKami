<?php

use App\Enums\ExecutionStatus;
use App\Enums\ModerationStatus;
use App\Enums\PublicationStatus;
use App\Models\Event;
use App\Models\Organizer;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->withSession(['_token' => 'synthetic-csrf-token'])->withHeader('X-CSRF-TOKEN', 'synthetic-csrf-token');
});

function eventPayload(array $override = []): array
{
    return array_merge([
        'title' => 'Kajian Sintetis',
        'starts_at' => now()->timezone('Asia/Makassar')->addDay()->format('Y-m-d\TH:i'),
        'mode' => 'offline',
        'venue' => 'Ruang uji',
        'is_contact_public' => false,
    ], $override);
}

it('creates a draft and permits publishing only after verification', function () {
    $owner = User::factory()->create();
    $organizer = Organizer::factory()->create(['user_id' => $owner->id]);
    $this->actingAs($owner)->post('/admin/events', eventPayload(['publication_status' => 'published']))->assertRedirect();
    $event = Event::firstOrFail();
    expect($event->publication_status)->toBe(PublicationStatus::Draft)
        ->and($event->starts_at->timezone('Asia/Makassar')->format('Y-m-d\TH:i'))->toBe(eventPayload()['starts_at']);
    $originalSlug = $event->slug;
    $this->actingAs($owner)->patch("/admin/events/{$event->id}", eventPayload(['title' => 'Judul Baru Sintetis']))->assertRedirect();
    expect($event->fresh()->slug)->toBe($originalSlug);
    $this->actingAs($owner)->patch("/admin/events/{$event->id}/publish")->assertForbidden();
    $organizer->forceFill(['verification_status' => 'verified'])->save();
    $this->actingAs($owner)->patch("/admin/events/{$event->id}/publish")->assertRedirect();
    expect($event->fresh()->publication_status)->toBe(PublicationStatus::Published);
    $this->actingAs($owner)->get('/admin/events')->assertOk();
    $this->actingAs($owner)->get("/admin/events/{$event->id}")->assertOk();
    $this->actingAs($owner)->get("/admin/events/{$event->id}/edit")->assertOk();
});

it('returns 404 for a foreign organizer and keeps moderation under super admin', function () {
    $owner = User::factory()->create();
    $organizer = Organizer::factory()->verified()->create(['user_id' => $owner->id]);
    $event = Event::factory()->published()->create(['organizer_id' => $organizer->id]);
    $other = User::factory()->create();
    Organizer::factory()->create(['user_id' => $other->id]);
    $this->actingAs($other)->get("/admin/events/{$event->id}")->assertNotFound();
    $this->actingAs($other)->patch("/admin/events/{$event->id}", eventPayload())->assertNotFound();
    $this->actingAs($owner)->patch("/super-admin/events/{$event->id}/hide", ['reason' => 'uji'])->assertForbidden();
    $super = User::factory()->create(['role' => 'super_admin']);
    $this->actingAs($super)->get('/super-admin/events')->assertOk();
    $this->actingAs($super)->patch("/super-admin/events/{$event->id}/hide", [])->assertSessionHasErrors('reason');
    $this->actingAs($super)->patch("/super-admin/events/{$event->id}/hide", ['reason' => 'Moderasi sintetis'])->assertRedirect();
    expect($event->fresh()->moderation_status)->toBe(ModerationStatus::Hidden);
    $this->get("/kajian/{$event->slug}")->assertNotFound();
    $this->actingAs($super)->patch("/super-admin/events/{$event->id}/unhide")->assertRedirect();
    $this->get("/kajian/{$event->slug}")->assertOk();
});

it('enforces execution transitions and soft deletion', function () {
    $owner = User::factory()->create();
    $organizer = Organizer::factory()->verified()->create(['user_id' => $owner->id]);
    $event = Event::factory()->published()->create(['organizer_id' => $organizer->id]);
    $this->actingAs($owner)->patch("/admin/events/{$event->id}/status", ['event_status' => 'completed'])->assertSessionHasErrors('event_status');
    $this->actingAs($owner)->patch("/admin/events/{$event->id}/status", ['event_status' => 'postponed'])->assertRedirect();
    expect($event->fresh()->event_status)->toBe(ExecutionStatus::Postponed);
    $this->actingAs($owner)->patch("/admin/events/{$event->id}/status", ['event_status' => 'scheduled'])->assertSessionHasErrors('starts_at');
    $this->actingAs($owner)->patch("/admin/events/{$event->id}/status", ['event_status' => 'canceled'])->assertRedirect();
    expect($event->fresh()->event_status)->toBe(ExecutionStatus::Canceled);
    $this->get("/kajian/{$event->slug}")->assertOk();
    $this->actingAs($owner)->delete("/admin/events/{$event->id}")->assertRedirect();
    $this->get("/kajian/{$event->slug}")->assertNotFound();
});
