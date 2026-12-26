<?php

use Illuminate\Support\Facades\Route;

it('rejects non-test database names before refreshing tables', function () {
    foreach (['kk_staging', 'kk_design', 'kajiankami'] as $database) {
        expect(fn () => Tests\TestCase::assertIsolated('testing', $database))->toThrow(RuntimeException::class);
    }
    expect(fn () => Tests\TestCase::assertIsolated('production', 'kk_ci'))->toThrow(RuntimeException::class);
});

it('boots Laravel and renders the foundation Blade page', function () {
    $this->withoutVite();

    $this->get('/up')->assertOk();
    $this->get('/')->assertOk()->assertSee('KajianKami');
    $this->get('/ui-preview')->assertOk()->assertSee('Fondasi tampilan KajianKami');
    $this->get('/ui-preview/organizer')->assertOk()->assertSee('Dashboard penyelenggara');
    $this->get('/ui-preview/super-admin')->assertOk()->assertSee('Dashboard Super Admin');
});

it('keeps private media outside the public path and registers Fortify routes', function () {
    expect(config('filesystems.disks.verification.root'))->toBe(storage_path('app/media/verification'))
        ->and(config('filesystems.disks.media.root'))->toBe(storage_path('app/media/public-candidates'))
        ->and(config('filesystems.links'))->toBe([])
        ->and(Route::has('login'))->toBeTrue()
        ->and(Route::has('register'))->toBeTrue();

    $this->get('/storage/verification/synthetic.png')->assertNotFound();
});
