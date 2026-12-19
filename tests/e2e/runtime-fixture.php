<?php

// Synthetic browser-test fixture. Invoke only inside a dedicated audit Compose project.
require dirname(__DIR__, 2).'/vendor/autoload.php';

$app = require dirname(__DIR__, 2).'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$action = $argv[1] ?? '';
$email = $argv[2] ?? '';
if (! str_ends_with($email, '@example.test') || app()->environment('production')) {
    fwrite(STDERR, "Synthetic fixture requires @example.test and nonproduction runtime.\n");
    exit(2);
}

if ($action === 'ensure-super') {
    $password = $argv[3] ?? '';
    if (strlen($password) < 12) {
        exit(2);
    }
    $user = App\Models\User::where('email', $email)->first();
    if (! $user) {
        $user = (new App\Models\User())->forceFill([
            'name' => 'Reviewer Browser Sintetis',
            'email' => $email,
            'password' => Illuminate\Support\Facades\Hash::make($password),
            'role' => App\Enums\UserRole::SuperAdmin->value,
            'is_active' => true,
            'email_verified_at' => now(),
        ]);
        $user->save();
    }
    echo $user->id;
    exit;
}

if ($action === 'verify-url') {
    $origin = $argv[3] ?? '';
    if (! in_array($origin, ['http://127.0.0.1:8081', 'http://127.0.0.1:8080', 'http://127.0.0.1:8097'], true)) {
        exit(2);
    }
    $user = App\Models\User::where('email', $email)->firstOrFail();
    Illuminate\Support\Facades\URL::forceRootUrl($origin);
    echo Illuminate\Support\Facades\URL::temporarySignedRoute(
        'verification.verify',
        now()->addMinutes(30),
        ['id' => $user->id, 'hash' => sha1($user->email)],
    );
    exit;
}

fwrite(STDERR, "Unknown fixture action.\n");
exit(2);
