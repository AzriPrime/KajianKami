<?php

use App\Models\User;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\URL;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->withSession(['_token' => 'synthetic-csrf-token'])
        ->withHeader('X-CSRF-TOKEN', 'synthetic-csrf-token');
});

it('logs a verified organizer in and out', function () {
    $user = User::factory()->create(['email' => 'login@example.test', 'password' => 'sandi-uji-panjang']);
    $this->post('/login', ['email' => 'LOGIN@EXAMPLE.TEST', 'password' => 'sandi-uji-panjang'])
        ->assertRedirect(route('admin.dashboard'));
    $this->assertAuthenticatedAs($user);
    $token = $this->app['session.store']->token();
    $this->withSession(['_token' => $token])->withHeader('X-CSRF-TOKEN', $token);
    $this->post('/logout')->assertRedirect(route('home'));
    $this->assertGuest();
});

it('resets a password with a synthetic local token', function () {
    $user = User::factory()->create(['email' => 'reset@example.test', 'password' => 'sandi-awal-panjang']);
    $token = Password::broker()->createToken($user);
    $this->post('/reset-password', [
        'token' => $token,
        'email' => $user->email,
        'password' => 'sandi-baru-panjang',
        'password_confirmation' => 'sandi-baru-panjang',
    ])->assertRedirect();
    expect(Hash::check('sandi-baru-panjang', $user->fresh()->password))->toBeTrue();
});

it('verifies email through a signed link', function () {
    $user = User::factory()->unverified()->create();
    $url = URL::temporarySignedRoute('verification.verify', now()->addMinutes(60), [
        'id' => $user->id,
        'hash' => sha1($user->email),
    ]);
    $this->actingAs($user)->get($url)->assertRedirect();
    expect($user->fresh()->hasVerifiedEmail())->toBeTrue();
});

it('locks out repeated failed login attempts', function () {
    User::factory()->create(['email' => 'throttle@example.test', 'password' => 'sandi-benar-panjang']);
    Event::fake([Lockout::class]);
    for ($attempt = 0; $attempt < 6; $attempt++) {
        $this->post('/login', [
            'email' => 'throttle@example.test',
            'password' => 'sandi-salah-panjang',
        ])->assertSessionHasErrors('email');
    }
    Event::assertDispatched(Lockout::class);
    $this->assertGuest();
});
