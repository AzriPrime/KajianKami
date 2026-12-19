<?php

// Reproducible visual-review data. Run only in the isolated audit Compose project.
require dirname(__DIR__, 2).'/vendor/autoload.php';

$app = require dirname(__DIR__, 2).'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

if (getenv('DESIGN_FIXTURE_ISOLATED') !== '1' || app()->environment('production') ||
    ! str_starts_with((string) getenv('DESIGN_FIXTURE_PROJECT'), 'kajiankami_audit_')) {
    fwrite(STDERR, "Design fixture requires an explicit isolated audit project.\n");
    exit(2);
}

$password = getenv('DESIGN_FIXTURE_PASSWORD');
if (! is_string($password) || strlen($password) < 16) {
    fwrite(STDERR, "Set an ephemeral DESIGN_FIXTURE_PASSWORD (16+ characters).\n");
    exit(2);
}

use App\Models\User;
use App\Models\Organizer;
use App\Models\Event;
use App\Models\Category;
use App\Enums\UserRole;
use App\Enums\VerificationStatus;
use App\Enums\PublicationStatus;
use App\Enums\ExecutionStatus;
use App\Enums\ModerationStatus;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;

$prefix = 'design-20261218-';
$account = function (string $kind, UserRole $role, bool $verified = true) use ($prefix, $password): User {
    $email = $prefix.$kind.'@example.test';
    $user = User::where('email', $email)->first() ?? new User();
    $user->forceFill([
        'name' => 'Akun Desain Sintetis '.ucfirst($kind),
        'email' => $email,
        'password' => Hash::make($password),
        'role' => $role->value,
        'is_active' => true,
        'email_verified_at' => $verified ? now() : null,
    ])->save();
    return $user;
};

$owner = $account('organizer', UserRole::OrganizerAdmin);
$super = $account('super', UserRole::SuperAdmin);
$unverified = $account('unverified', UserRole::OrganizerAdmin, false);
$pendingOwner = $account('pending', UserRole::OrganizerAdmin);

$organizer = Organizer::where('user_id', $owner->id)->first() ?? new Organizer();
$organizer->forceFill([
    'user_id' => $owner->id,
    'name' => 'Masjid Contoh Sintetis Makassar',
    'slug' => 'masjid-contoh-sintetis-makassar',
    'type' => 'masjid',
    'description' => 'Profil untuk evaluasi visual lokal dengan data sintetis.',
    'province' => 'Sulawesi Selatan',
    'city' => 'Makassar',
    'district' => 'Panakkukang',
    'address' => 'Alamat contoh sintetis, Makassar',
    'latitude' => -5.147665,
    'longitude' => 119.432732,
    'google_maps_url' => 'https://maps.google.com/?q=-5.147665,119.432732',
    'verification_status' => VerificationStatus::Verified->value,
    'verification_submitted_at' => now()->subDay(),
    'verified_at' => now(),
    'verified_by' => $super->id,
    'ktp_path' => 'synthetic/ktp-design.png',
    'sk_takmir_path' => 'synthetic/sk-design.pdf',
])->save();

$pendingOrganizer = Organizer::where('user_id', $pendingOwner->id)->first() ?? new Organizer();
$pendingOrganizer->forceFill([
    'user_id' => $pendingOwner->id,
    'name' => 'Masjid Menunggu Review Sintetis',
    'slug' => 'masjid-menunggu-review-sintetis',
    'type' => 'masjid',
    'province' => 'Sulawesi Selatan',
    'city' => 'Makassar',
    'address' => 'Alamat review sintetis',
    'latitude' => -5.150000,
    'longitude' => 119.430000,
    'google_maps_url' => 'https://maps.google.com/?q=-5.150000,119.430000',
    'verification_status' => VerificationStatus::Pending->value,
    'verification_submitted_at' => now(),
    'ktp_path' => 'synthetic/ktp-pending-design.png',
    'sk_takmir_path' => 'synthetic/sk-pending-design.pdf',
])->save();

$category = Category::where('slug', 'kajian-umum')->first();
if (! $category) {
    $category = new Category();
    $category->forceFill(['name' => 'Kajian Umum', 'slug' => 'kajian-umum', 'is_active' => true])->save();
    $category = Category::where('slug', 'kajian-umum')->firstOrFail();
}

$event = Event::where('slug', 'kajian-desain-sintetis-makassar')->first() ?? new Event();
$event->forceFill([
    'organizer_id' => $organizer->id,
    'title' => 'Kajian Desain Sintetis Makassar',
    'slug' => 'kajian-desain-sintetis-makassar',
    'theme' => 'Belajar bersama',
    'description' => 'Kegiatan contoh untuk pemeriksaan antarmuka desktop dan mobile.',
    'speaker' => 'Pemateri Sintetis',
    'starts_at' => now()->addDays(3),
    'mode' => 'offline',
    'venue' => 'Ruang Contoh Sintetis',
    'latitude' => -5.147665,
    'longitude' => 119.432732,
    'publication_status' => PublicationStatus::Published->value,
    'published_at' => now(),
    'event_status' => ExecutionStatus::Scheduled->value,
    'moderation_status' => ModerationStatus::Visible->value,
])->save();
$event->categories()->sync([$category->id]);

$draft = Event::where('slug', 'draft-desain-sintetis')->first() ?? new Event();
$draft->forceFill([
    'organizer_id' => $organizer->id,
    'title' => 'Draft Desain Sintetis',
    'slug' => 'draft-desain-sintetis',
    'starts_at' => now()->addDays(5),
    'mode' => 'offline',
    'venue' => 'Ruang Contoh Sintetis',
    'publication_status' => PublicationStatus::Draft->value,
    'event_status' => ExecutionStatus::Scheduled->value,
    'moderation_status' => ModerationStatus::Visible->value,
])->save();

$resetToken = Password::createToken($owner);
echo json_encode([
    'owner_email' => $owner->email,
    'super_email' => $super->email,
    'unverified_email' => $unverified->email,
    'organizer_id' => $organizer->id,
    'organizer_slug' => $organizer->slug,
    'pending_organizer_id' => $pendingOrganizer->id,
    'event_id' => $event->id,
    'event_slug' => $event->slug,
    'draft_id' => $draft->id,
    'reset_token' => $resetToken,
], JSON_THROW_ON_ERROR);
