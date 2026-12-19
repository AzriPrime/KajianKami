<?php

// Run only in the local design container with kalsel.json beside this file.
use App\Models\{Organizer, Event, User, Category};
use App\Enums\{UserRole, VerificationStatus, ExecutionStatus, PublicationStatus, ModerationStatus};
use Illuminate\Support\Facades\{DB, Hash};
use Illuminate\Support\Str;

require getcwd().'/vendor/autoload.php';
$app = require getcwd().'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
if (!$app->environment('local') || DB::connection()->getDatabaseName() !== 'kk_design'
    || getenv('DESIGN_FIXTURE_PROJECT') !== 'kajiankami_audit_luxe') {
    throw new RuntimeException('Requires isolated kk_design.');
}

$rows = collect(json_decode(file_get_contents(__DIR__.'/kalsel.json'), true, flags: JSON_THROW_ON_ERROR));
if ($rows->countBy('city')->all() !== ['Banjarmasin'=>10, 'Banjarbaru'=>10, 'Martapura'=>10]
    || $rows->unique(fn($r) => $r['city'].$r['name'])->count() !== 30) {
    throw new RuntimeException('Expected ten distinct mosques per area.');
}
$themes = [
    'Menata Hati dalam Salat', 'Membaca Al-Qur’an dengan Tartil', 'Adab dalam Keluarga',
    'Bekal Menyambut Ramadan', 'Belajar Sabar dalam Keseharian', 'Menjaga Lisan',
    'Fikih Jual Beli', 'Mengenal Zakat Mal', 'Tafsir Surah Al-Asr', 'Adab Menuntut Ilmu',
    'Merawat Silaturahmi', 'Kisah Nabi Ibrahim', 'Belajar Ilmu Tajwid', 'Meneladani Akhlak Rasul',
    'Sedekah dan Kepedulian Sosial', 'Makna Doa Sehari-hari', 'Berbakti kepada Orang Tua',
    'Mendidik Anak dengan Kasih Sayang', 'Fikih Bersuci', 'Membiasakan Syukur',
    'Mengenal Asmaulhusna', 'Tafsir Surah Al-Ikhlas', 'Etika Bertetangga', 'Menjaga Amanah',
    'Belajar Membaca Huruf Hijaiyah', 'Mengenal Sejarah Hijrah', 'Tuntunan Salat Musafir',
    'Fikih Puasa', 'Menjaga Waktu', 'Mengenal Wakaf',
];
DB::transaction(function () use ($rows, $themes) {
    $prefix = 'design-20261218-';
    $reviewer = User::where('role', UserRole::SuperAdmin)
        ->where('is_active', true)
        ->whereIn('email', ['admin@admin.test', $prefix.'super@example.test'])
        ->orderByRaw('CASE WHEN email = ? THEN 0 ELSE 1 END', ['admin@admin.test'])
        ->firstOrFail();
    $category = Category::whereSlug('kajian-umum')->firstOrFail();
    $legacy = [
        ['organizer','masjid-contoh-sintetis-makassar','kajian-desain-sintetis-makassar'],
        ['contoh0','contoh-0','contoh-0'], ['contoh1','contoh-1','contoh-1'], ['contoh2','contoh-2','contoh-2'],
    ];
    $images = Organizer::whereIn('slug', array_column($legacy, 1))->pluck('logo_path','slug');
    foreach (range(0,29) as $i) {
        $row = $rows[($i % 3)*10 + intdiv($i,3)];
        $key = 'demo-'.Str::slug($row['city'].'-'.$row['name']);
        [$owner,$slug,$eventSlug] = $legacy[$i] ?? [$key,$key,'kajian-'.$key];
        $user = User::firstOrNew(['email'=>$prefix.$owner.'@example.test']);
        if (!$user->exists) {
            $user->forceFill(['name'=>'Pengelola contoh '.($i+1),'password'=>Hash::make(Str::random(48)),
                'role'=>UserRole::OrganizerAdmin,'is_active'=>true,'email_verified_at'=>now()])->save();
        }
        $org = Organizer::whereSlug($slug)->whereUserId($user->id)->first() ?? (new Organizer())->forceFill(['slug'=>$slug,'user_id'=>$user->id]);
        $query = implode(', ',[$row['name'],$row['address'],$row['city'],'Kalimantan Selatan']);
        $map = 'https://www.google.com/maps/search/?api=1&query='.rawurlencode($query);
        $org->forceFill([
            'name'=>$row['name'], 'type'=>'masjid', 'province'=>'Kalimantan Selatan',
            'address'=>$row['address'], 'city'=>$row['city'], 'district'=>null,
            'latitude'=>$row['latitude'], 'longitude'=>$row['longitude'], 'google_maps_url'=>$map,
            'logo_path'=>$images[$legacy[$i%4][1]] ?? null,
            'description'=>'Profil demonstrasi. Gambar merupakan ilustrasi dan jadwal kajian adalah contoh.',
            'verification_status'=>VerificationStatus::Verified,'verified_by'=>$reviewer->id,
            'verified_at'=>now(),'verification_submitted_at'=>now()->subDay(),
        ])->save();
        $event = Event::whereSlug($eventSlug)->whereOrganizerId($org->id)->first() ?? (new Event())->forceFill(['slug'=>$eventSlug,'organizer_id'=>$org->id]);
        $event->forceFill([
            'title'=>$themes[$i], 'theme'=>'Kajian umum',
            'description'=>'Simulasi untuk pratinjau KajianKami. Jadwal dan pemateri fiktif. Hubungi pengurus masjid untuk agenda resmi.',
            'speaker'=>['Ustaz Faris Hakim','Ustaz Ilham Naufal','Ustazah Hana Salim','Ustaz Yusuf Amir','Ustazah Nisa Zahra'][$i%5],
            'starts_at'=>now('Asia/Makassar')->addDays(1+intdiv($i,3))->setTime([8,16,18][$i%3],30)->utc(),
            'mode'=>'offline','venue'=>$query,'map_url'=>$map,'latitude'=>null,'longitude'=>null,
            'publication_status'=>PublicationStatus::Published,'published_at'=>now(),
            'event_status'=>ExecutionStatus::Scheduled,'moderation_status'=>ModerationStatus::Visible,
        ])->save();
        $event->categories()->sync([$category->id]);
    }
});
echo Organizer::publicEligible()->count().' mosques, '.Event::publicEligible()->upcoming()->count()." upcoming events\n";

