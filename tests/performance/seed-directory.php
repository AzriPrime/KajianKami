<?php

// One-time synthetic NFR fixture. Invoke only in the dedicated Compose override.
require dirname(__DIR__, 2).'/vendor/autoload.php';

$app = require dirname(__DIR__, 2).'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

if (getenv('KAJIANKAMI_PROBE_PROJECT') !== 'kajiankami_nfr_probe_20261218'
    || config('database.connections.pgsql.database') !== 'kajiankami_nfr_probe'
    || app()->environment('production')
    || DB::table('users')->exists()
    || DB::table('organizers')->exists()
    || DB::table('events')->exists()
    || DB::table('categories')->count() !== 4) {
    fwrite(STDERR, "Refusing to seed a nonempty or nonisolated NFR database.\n");
    exit(2);
}

$now = now();
$password = Hash::make('Synthetic-NFR-Only-'.bin2hex(random_bytes(12)));
$png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+aRzQAAAAASUVORK5CYII=', true);
$categoryIds = DB::table('categories')->orderBy('id')->pluck('id')->all();
$organizerIds = [];

DB::transaction(function () use ($now, $password, $png, $categoryIds, &$organizerIds): void {
    $reviewerId = DB::table('users')->insertGetId([
        'name' => 'Reviewer NFR Sintetis',
        'email' => 'reviewer-nfr@example.test',
        'password' => $password,
        'role' => 'super_admin',
        'is_active' => true,
        'email_verified_at' => $now,
        'created_at' => $now,
        'updated_at' => $now,
    ]);

    for ($i = 1; $i <= 60; $i++) {
        $number = str_pad((string) $i, 3, '0', STR_PAD_LEFT);
        $city = $i % 2 === 0 ? 'Makassar' : 'Gowa';
        $userId = DB::table('users')->insertGetId([
            'name' => 'Pengelola NFR Sintetis '.$number,
            'email' => 'owner-nfr-'.$number.'@example.test',
            'password' => $password,
            'role' => 'organizer_admin',
            'is_active' => true,
            'email_verified_at' => $now,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        $ktp = 'ktp/nfr-'.$number.'.png';
        $sk = 'sk/nfr-'.$number.'.png';
        $logo = 'public-candidates/logos/nfr-'.$number.'.png';
        Storage::disk('verification')->put($ktp, $png);
        Storage::disk('verification')->put($sk, $png);
        Storage::disk('media')->put($logo, $png);
        $organizerIds[] = DB::table('organizers')->insertGetId([
            'user_id' => $userId,
            'name' => 'Masjid NFR Sintetis '.$number,
            'slug' => 'masjid-nfr-sintetis-'.$number,
            'type' => 'masjid',
            'province' => 'Sulawesi Selatan',
            'city' => $city,
            'address' => 'Alamat uji sintetis '.$number,
            'logo_path' => $logo,
            'latitude' => -5.147665,
            'longitude' => 119.432732,
            'google_maps_url' => 'https://maps.google.com/?q=-5.147665,119.432732',
            'ktp_path' => $ktp,
            'sk_takmir_path' => $sk,
            'verification_status' => 'verified',
            'verification_submitted_at' => $now,
            'verified_by' => $reviewerId,
            'verified_at' => $now,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    }

    $events = [];
    for ($i = 1; $i <= 1200; $i++) {
        $number = str_pad((string) $i, 4, '0', STR_PAD_LEFT);
        $starts = $now->copy()->addDays(($i % 60) - 15);
        $published = $i % 10 !== 0;
        $events[] = [
            'organizer_id' => $organizerIds[($i - 1) % count($organizerIds)],
            'title' => 'Kajian NFR Sintetis '.$number,
            'slug' => 'kajian-nfr-sintetis-'.$number,
            'theme' => 'Tafsir dan Hadis Sintetis',
            'description' => str_repeat('Materi sintetis untuk uji performa. ', 4),
            'speaker' => 'Pemateri NFR Sintetis',
            'starts_at' => $starts,
            'mode' => 'offline',
            'venue' => 'Ruang NFR Sintetis',
            'publication_status' => $published ? 'published' : 'draft',
            'event_status' => 'scheduled',
            'moderation_status' => $i % 20 === 0 ? 'hidden' : 'visible',
            'published_at' => $published ? $now : null,
            'created_at' => $now,
            'updated_at' => $now,
        ];
        if (count($events) === 200) {
            DB::table('events')->insert($events);
            $events = [];
        }
    }

    $pivot = [];
    foreach (DB::table('events')->orderBy('id')->pluck('id') as $index => $eventId) {
        $pivot[] = ['event_id' => $eventId, 'category_id' => $categoryIds[$index % count($categoryIds)]];
        if (count($pivot) === 200) {
            DB::table('event_categories')->insert($pivot);
            $pivot = [];
        }
    }
});

echo json_encode([
    'users' => DB::table('users')->count(),
    'organizers' => DB::table('organizers')->count(),
    'events' => DB::table('events')->count(),
    'categories' => DB::table('categories')->count(),
    'event_categories' => DB::table('event_categories')->count(),
    'public_events' => DB::table('events')->where('publication_status', 'published')->where('moderation_status', 'visible')->count(),
], JSON_THROW_ON_ERROR).PHP_EOL;
