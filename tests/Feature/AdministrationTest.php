<?php

use App\Models\Category;
use App\Models\Organizer;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->withSession(['_token' => 'synthetic-csrf-token'])->withHeader('X-CSRF-TOKEN', 'synthetic-csrf-token');
});

it('limits category mutations to super admin and preserves category slug', function () {
    $owner = User::factory()->create();
    $this->actingAs($owner)->post('/super-admin/categories', ['name' => 'Tafsir'])->assertForbidden();
    $super = User::factory()->create(['role' => 'super_admin']);
    $this->actingAs($super)->post('/super-admin/categories', ['name' => 'Tafsir'])->assertRedirect();
    $category = Category::firstOrFail();
    $this->actingAs($super)->get('/super-admin/categories')->assertOk();
    $slug = $category->slug;
    $this->actingAs($super)->patch("/super-admin/categories/{$category->id}", ['name' => 'Tafsir Baru', 'is_active' => false, 'slug' => 'forced'])->assertRedirect();
    expect($category->fresh()->slug)->toBe($slug)->and($category->fresh()->is_active)->toBeFalse();
    $this->actingAs($super)->post('/super-admin/categories', ['name' => 'TAFSIR BARU'])->assertSessionHasErrors('name');
});

it('deactivates only organizer accounts and revokes their business access', function () {
    $super = User::factory()->create(['role' => 'super_admin']);
    $owner = User::factory()->create();
    $organizer = Organizer::factory()->verified()->create(['user_id' => $owner->id]);
    $this->actingAs($super)->get('/super-admin')->assertOk();
    $this->actingAs($super)->get('/super-admin/users')->assertOk();
    $this->actingAs($super)->patch("/super-admin/users/{$owner->id}/status", ['is_active' => false])->assertSessionHasErrors('reason');
    $this->actingAs($super)->patch("/super-admin/users/{$super->id}/status", ['is_active' => false, 'reason' => 'uji'])->assertForbidden();
    $this->actingAs($super)->patch("/super-admin/users/{$owner->id}/status", ['is_active' => false, 'reason' => 'Penonaktifan sintetis'])->assertRedirect();
    expect($owner->fresh()->is_active)->toBeFalse();
    $this->get("/masjid/{$organizer->slug}")->assertNotFound();
    $this->actingAs($owner)->get('/admin')->assertRedirect(route('login'));
});
