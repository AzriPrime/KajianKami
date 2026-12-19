<?php

use App\Models\Event;
use App\Models\Organizer;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('sorts and filters public mosques by haversine distance while retaining city filters', function () {
    $near = Organizer::factory()->verified()->create(['name' => 'Masjid Dekat', 'latitude' => -5.147665, 'longitude' => 119.432732]);
    Organizer::factory()->verified()->create(['name' => 'Masjid Jauh', 'latitude' => -5.220000, 'longitude' => 119.432732]);
    Organizer::factory()->create(['name' => 'Masjid Tersembunyi', 'latitude' => -5.147665, 'longitude' => 119.432732]);

    $this->get('/masjid?near_lat=-5.147665&near_lon=119.432732&radius=1')
        ->assertOk()->assertSee('Masjid Dekat')->assertDontSee('Masjid Jauh')->assertDontSee('Masjid Tersembunyi');
    $this->get('/masjid?near_lat=-5.147665&near_lon=119.432732&radius=25&city=Makassar')
        ->assertOk()->assertSeeInOrder(['Masjid Dekat', 'Masjid Jauh']);
    $this->get('/masjid?city=Makassar')->assertOk()->assertSee($near->name);
});

it('uses alternate event coordinates and falls back to organizer location', function () {
    $organizer = Organizer::factory()->verified()->create(['latitude' => -5.147665, 'longitude' => 119.432732]);
    $near = Event::factory()->published()->create(['organizer_id' => $organizer->id, 'title' => 'Kajian Lokasi Organisasi']);
    $alternate = Event::factory()->published()->create(['organizer_id' => $organizer->id, 'title' => 'Kajian Lokasi Alternatif', 'latitude' => -5.220000, 'longitude' => 119.432732]);
    $online = Event::factory()->published()->create(['organizer_id' => $organizer->id, 'title' => 'Kajian Daring', 'mode' => 'online']);
    $hidden = Event::factory()->published()->create(['organizer_id' => $organizer->id, 'title' => 'Kajian Tersembunyi', 'moderation_status' => 'hidden']);

    $this->get('/kajian?near_lat=-5.147665&near_lon=119.432732&radius=1')
        ->assertOk()->assertSee(route('events.show', $near->slug))->assertDontSee(route('events.show', $alternate->slug))
        ->assertDontSee(route('events.show', $online->slug))->assertDontSee(route('events.show', $hidden->slug));
    $this->get('/kajian?near_lat=-5.147665&near_lon=119.432732&radius=25')
        ->assertOk()->assertSeeInOrder([route('events.show', $near->slug), route('events.show', $alternate->slug)]);
});

it('rejects partial or invalid coordinates and keeps city fallback available', function () {
    $this->get('/kajian?near_lat=-5.1&radius=5')->assertOk()->assertSee('Filter tidak valid');
    $this->get('/masjid?near_lat=91&near_lon=119&radius=5')->assertOk()->assertSee('Filter tidak valid');
    $this->get('/kajian?near_lat=-5&near_lon=119&radius=2')->assertOk()->assertSee('Filter tidak valid');
    $this->get('/kajian?city=Makassar')->assertOk()->assertDontSee('Filter tidak valid');
});

it('validates alternate event coordinates on server and stores only a complete pair', function () {
    $this->withSession(['_token' => 'synthetic-csrf-token'])->withHeader('X-CSRF-TOKEN', 'synthetic-csrf-token');
    $organizer = Organizer::factory()->verified()->create();
    $payload = [
        'title' => 'Kajian Alternatif Sintetis',
        'starts_at' => now()->timezone('Asia/Makassar')->addDay()->format('Y-m-d\TH:i'),
        'mode' => 'offline',
        'venue' => 'Tempat sintetis',
    ];
    $this->actingAs($organizer->user)->post('/admin/events', [...$payload, 'latitude' => -5.2])
        ->assertSessionHasErrors('longitude');
    $this->actingAs($organizer->user)->post('/admin/events', [...$payload, 'latitude' => -5.2, 'longitude' => 181])
        ->assertSessionHasErrors('longitude');
    $this->actingAs($organizer->user)->post('/admin/events', [...$payload, 'latitude' => -5.2, 'longitude' => 119.4])
        ->assertRedirect();
    $event = Event::where('title', $payload['title'])->firstOrFail();
    expect((float) $event->latitude)->toBe(-5.2)->and((float) $event->longitude)->toBe(119.4);
});
