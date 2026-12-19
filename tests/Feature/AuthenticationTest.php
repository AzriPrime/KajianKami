<?php

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->withSession(['_token' => 'synthetic-csrf-token'])
        ->withHeader('X-CSRF-TOKEN', 'synthetic-csrf-token');
});

it('registers only an unverified organizer with a normalized email', function () {
    Notification::fake();

    $this->post('/register', [
        'name' => 'Pengelola Sintetis',
        'email' => 'ADMIN@EXAMPLE.TEST',
        'password' => 'sandi-uji-panjang',
        'password_confirmation' => 'sandi-uji-panjang',
        'role' => 'super_admin',
    ])->assertRedirect(route('verification.notice'));

    $user = User::where('email', 'admin@example.test')->firstOrFail();
    expect($user->role)->toBe(UserRole::OrganizerAdmin)
        ->and($user->hasVerifiedEmail())->toBeFalse();
    Notification::assertSentTo($user, VerifyEmail::class);
});

it('denies duplicate registration and inactive login', function () {
    User::factory()->create(['email' => 'taken@example.test']);
    $this->post('/register', [
        'name' => 'Duplikat',
        'email' => 'TAKEN@EXAMPLE.TEST',
        'password' => 'sandi-uji-panjang',
        'password_confirmation' => 'sandi-uji-panjang',
    ])->assertSessionHasErrors('email');

    User::factory()->create([
        'email' => 'inactive@example.test',
        'password' => 'sandi-uji-panjang',
        'is_active' => false,
    ]);
    $this->post('/login', [
        'email' => 'inactive@example.test',
        'password' => 'sandi-uji-panjang',
    ])->assertSessionHasErrors('email');
    $this->assertGuest();
});

it('requires email verification and enforces dashboard roles', function () {
    $owner = User::factory()->unverified()->create(['password' => 'sandi-uji-panjang']);
    $this->actingAs($owner)->get('/admin')->assertRedirect(route('verification.notice'));

    $owner->markEmailAsVerified();
    $this->actingAs($owner)->get('/admin')->assertOk();
    $this->actingAs($owner)->get('/super-admin')->assertForbidden();

    $super = User::factory()->create(['role' => UserRole::SuperAdmin]);
    $this->actingAs($super)->get('/super-admin')->assertOk();
    $this->actingAs($super)->get('/admin')->assertForbidden();
});
