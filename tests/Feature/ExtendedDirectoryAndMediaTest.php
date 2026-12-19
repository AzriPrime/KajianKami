<?php

use App\Models\Category;
use App\Models\Event;
use App\Models\Organizer;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

beforeEach(function () {
    Storage::fake('verification');
    Storage::fake('media');
    $this->withSession(['_token' => 'synthetic-csrf-token'])
        ->withHeader('X-CSRF-TOKEN', 'synthetic-csrf-token');
});

it('paginates populated mosque results and combines event filters', function () {
    for ($index = 1; $index <= 13; $index++) {
        Organizer::factory()->verified()->create([
            'name' => sprintf('Masjid Sintetis %02d', $index),
            'city' => 'Makassar',
            'province' => 'Sulawesi Selatan',
        ]);
    }
    $this->get('/masjid')->assertOk()->assertSee('Masjid Sintetis 01')->assertDontSee('Masjid Sintetis 13');
    $this->get('/masjid?page=2')->assertOk()->assertSee('Masjid Sintetis 13');
    $this->get('/masjid?q=Masjid%20Sintetis%2013&city=Makassar&province=Sulawesi%20Selatan')
        ->assertOk()->assertSee('Masjid Sintetis 13')->assertDontSee('Masjid Sintetis 01');

    $organizer = Organizer::where('name', 'Masjid Sintetis 13')->firstOrFail();
    $category = Category::factory()->create(['name' => 'Tema Sintetis']);
    $event = Event::factory()->published()->create([
        'organizer_id' => $organizer->id,
        'title' => 'Kajian Tematik Sintetis',
        'theme' => 'Akhlak',
        'speaker' => 'Pemateri Uji',
        'starts_at' => '2026-12-20 02:00:00+00',
    ]);
    $event->categories()->attach($category);
    $this->get('/kajian?q=Pemateri%20Uji&city=Makassar&province=Sulawesi%20Selatan&category='.$category->slug.'&date_from=2026-12-20&date_to=2026-12-20')
        ->assertOk()->assertSee(route('events.show', $event->slug));
    $this->get('/kajian?category='.$category->slug.'&date_from=2026-12-21')
        ->assertOk()->assertDontSee(route('events.show', $event->slug));
});

it('shares only eligible events and escapes calendar text', function () {
    $organizer = Organizer::factory()->verified()->create();
    $event = Event::factory()->published()->create([
        'organizer_id' => $organizer->id,
        'title' => 'Kajian, Satu; Dua',
        'venue' => 'Ruang, Uji',
    ]);
    $this->get("/kajian/{$event->slug}")->assertOk()
        ->assertSee('Bagikan lewat WhatsApp')
        ->assertSee(rawurlencode($event->title.' '.route('events.show', $event->slug)), false);
    $this->get("/kajian/{$event->slug}/kalender.ics")->assertOk()
        ->assertSee('SUMMARY:Kajian\\, Satu\\; Dua', false)
        ->assertSee('LOCATION:Ruang\\, Uji', false);
    $event->forceFill(['moderation_status' => 'hidden'])->save();
    $this->get("/kajian/{$event->slug}/kalender.ics")->assertNotFound();
});

it('rejects synthetic evidence and media with invalid type or size', function () {
    $owner = User::factory()->create();
    Organizer::factory()->create(['user_id' => $owner->id]);
    $this->actingAs($owner)->post('/admin/verification/submit', [
        'ktp' => UploadedFile::fake()->create('ktp.pdf', 1, 'application/pdf'),
    ])->assertSessionHasErrors('ktp');
    $this->actingAs($owner)->post('/admin/verification/submit', [
        'ktp' => UploadedFile::fake()->create('ktp.png', 2049, 'image/png'),
    ])->assertSessionHasErrors('ktp');
    $this->actingAs($owner)->post('/admin/events', [
        'title' => 'Kajian Media Sintetis',
        'starts_at' => now()->timezone('Asia/Makassar')->addDay()->format('Y-m-d\TH:i'),
        'mode' => 'offline',
        'venue' => 'Ruang uji',
        'poster' => UploadedFile::fake()->create('poster.php', 1, 'application/x-php'),
    ])->assertSessionHasErrors('poster');
});
