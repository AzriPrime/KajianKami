<?php

use App\Models\{Category, Event, Organizer, User};
use App\Enums\UserRole;
use Illuminate\Support\Facades\{DB, Storage};
use Illuminate\Support\Str;

require getcwd().'/vendor/autoload.php';
$app = require getcwd().'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
if (!$app->environment('staging') || DB::connection()->getDatabaseName() !== 'kk_staging'
    || config('mail.mailers.smtp.host') !== 'mailpit' || User::exists()) {
    throw new RuntimeException('Requires empty isolated staging with Mailpit.');
}
$rows = json_decode(file_get_contents(__DIR__.'/kalsel.json'), true, flags: JSON_THROW_ON_ERROR);
$images = Storage::disk('media')->files('demo-mosques');
$passwords = json_decode(stream_get_contents(STDIN), true, flags: JSON_THROW_ON_ERROR);
foreach (['admin', 'owner'] as $key) {
    if (strlen($passwords[$key] ?? '') < 20) {
        throw new RuntimeException('Missing staging credential.');
    }
}
DB::transaction(function () use ($rows, $images, $passwords) {
    $admin = User::factory()->create(['role'=>UserRole::SuperAdmin, 'email'=>'admin@admin.test',
        'name'=>'Admin Uji', 'password'=>$passwords['admin'], 'is_active'=>true]);
    $categories = Category::where('is_active', true)->get();
    foreach ($rows as $i => $row) {
        $owner = User::factory()->create(['email'=>'pengurus'.($i+1).'@example.test',
            'password'=>$i === 0 ? $passwords['owner'] : Str::random(44),
            'role'=>UserRole::OrganizerAdmin, 'is_active'=>true]);
        $map = 'https://www.google.com/maps/search/?api=1&query='.rawurlencode($row['name'].', '.$row['address'].', '.$row['city']);
        $org = Organizer::factory()->verified()->create([
            ...array_intersect_key($row, array_flip(['name','address','city','latitude','longitude'])),
            'province'=>'Kalimantan Selatan', 'slug'=>Str::slug($row['name'].'-'.$row['city']).'-'.$i,
            'user_id'=>$owner->id, 'verified_by'=>$admin->id, 'google_maps_url'=>$map,
            'logo_path'=>$images ? $images[$i % count($images)] : null,
            'ktp_path'=>null, 'sk_takmir_path'=>null, 'contact'=>'080000000000',
            'description'=>'Profil uji dengan ilustrasi masjid dan jadwal contoh.',
        ]);
        $category = $categories[$i % $categories->count()];
        $event = Event::factory()->published()->create([
            'organizer_id'=>$org->id, 'map_url'=>$map, 'venue'=>$org->name,
            'title'=>['Tafsir Surah Al-Asr','Hadis tentang Niat','Fikih Bersuci','Adab Bertetangga'][$i % 4],
            'speaker'=>['Ustaz Faris Hakim','Ustaz Ilham Naufal','Ustazah Hana Salim'][$i % 3],
            'starts_at'=>now('Asia/Makassar')->addDays(1+$i%10)->setTime(8+5*intdiv($i,10),30)->utc(),
            'description'=>'Jadwal dan pemateri fiktif untuk pengujian.',
        ]);
        $event->categories()->attach($category);
    }
});
echo Event::publicEligible()->upcoming()->count()." upcoming events\n";
