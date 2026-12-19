<?php

use App\Models\Event;
use App\Models\Organizer;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

it('filters public eligibility consistently across home, lists, details and media', function () {
    Storage::fake('media');
    $active = Organizer::factory()->verified()->create(['logo_path' => 'logos/synthetic.png', 'is_contact_public' => false, 'contact' => 'private-contact']);
    Storage::disk('media')->put('logos/synthetic.png', base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+aRzQAAAAASUVORK5CYII='));
    $event = Event::factory()->published()->create(['organizer_id' => $active->id, 'poster_path' => 'posters/synthetic.png', 'is_contact_public' => false, 'contact' => 'private-event-contact']);
    Storage::disk('media')->put('posters/synthetic.png', Storage::disk('media')->get('logos/synthetic.png'));
    $hidden = Event::factory()->published()->create(['organizer_id' => $active->id, 'moderation_status' => 'hidden']);
    $pending = Organizer::factory()->create();
    Event::factory()->published()->create(['organizer_id' => $pending->id]);

    $this->get('/')->assertOk()->assertSee(route('events.show', $event->slug))->assertDontSee(route('events.show', $hidden->slug));
    $this->get('/masjid')->assertOk()->assertSee($active->name)->assertDontSee($pending->name);
    $this->get('/kajian')->assertOk()->assertSee($active->name)->assertSee($active->address)->assertDontSeeText($event->title)->assertSee(route('events.show', $event->slug))->assertDontSee(route('events.show', $hidden->slug));
    $this->get("/masjid/{$active->slug}")->assertOk()->assertDontSee('private-contact');
    $this->get("/kajian/{$event->slug}")->assertOk()->assertDontSee('private-event-contact');
    $this->get("/kajian/{$hidden->slug}")->assertNotFound();
    $this->get("/kajian/{$event->slug}/kalender.ics")->assertOk()->assertSee('BEGIN:VCALENDAR');
    $this->get("/kajian/{$hidden->slug}/kalender.ics")->assertNotFound();
    $this->get("/media/logo/{$active->slug}")->assertOk()->assertHeader('X-Content-Type-Options', 'nosniff');
    $this->get("/media/poster/{$event->slug}")->assertOk();
    $foreign = User::factory()->create();
    Organizer::factory()->create(['user_id' => $foreign->id]);
    $this->actingAs($foreign)->get("/admin/media/poster/{$event->id}")->assertNotFound();
    $this->actingAs($active->user)->get("/admin/media/poster/{$event->id}")->assertOk();
    $this->actingAs($active->user)->get('/admin/media/logo')->assertOk();
    $super = User::factory()->create(['role' => 'super_admin']);
    $this->actingAs($super)->get("/super-admin/media/logo/{$active->id}")->assertOk();
    $active->user->forceFill(['is_active' => false])->save();
    $this->get("/masjid/{$active->slug}")->assertNotFound();
    $this->get("/kajian/{$event->slug}")->assertNotFound();
    $this->get("/media/logo/{$active->slug}")->assertNotFound();
    $this->get("/media/poster/{$event->slug}")->assertNotFound();
    $this->get("/kajian/{$event->slug}/kalender.ics")->assertNotFound();
});

it('applies WITA date filters and reports malformed GET filters without loops', function () {
    $organizer = Organizer::factory()->verified()->create();
    $event = Event::factory()->published()->create(['organizer_id' => $organizer->id, 'starts_at' => '2026-12-14 16:30:00+00']);
    $this->get('/kajian?date_from=2026-12-15&date_to=2026-12-15')->assertOk()->assertSee(route('events.show', $event->slug));
    $this->get('/kajian?date_from=2026-12-16')->assertOk()->assertDontSee(route('events.show', $event->slug));
    $this->get('/kajian?date_from=invalid')->assertOk()->assertSee('Filter tidak valid');
    $this->get('/masjid?page=invalid')->assertOk()->assertSee('Filter tidak valid');
});
