<?php

use App\Models\Event;
use App\Models\Organizer;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('counts own events and only publicly eligible records in the two dashboards', function () {
    $owner = User::factory()->create();
    $organizer = Organizer::factory()->verified()->create(['user_id' => $owner->id]);
    Event::factory()->published()->create(['organizer_id' => $organizer->id]);
    Event::factory()->published()->create([
        'organizer_id' => $organizer->id,
        'moderation_status' => 'hidden',
    ]);
    Organizer::factory()->create(['verification_submitted_at' => now()]);

    $ownerDashboard = $this->actingAs($owner)->get('/admin')->assertOk();
    expect(strip_tags($ownerDashboard->getContent()))->toMatch('/Kegiatan\s*2/');

    $super = User::factory()->create(['role' => 'super_admin']);
    $superDashboard = $this->actingAs($super)->get('/super-admin')->assertOk();
    $text = strip_tags($superDashboard->getContent());
    expect($text)->toMatch('/Pengajuan menunggu\s*1/')
        ->toMatch('/Masjid terlihat publik\s*1/')
        ->toMatch('/Kajian terlihat publik\s*1/');
});
