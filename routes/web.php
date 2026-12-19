<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrganizerController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\PublicDirectoryController;
use App\Http\Controllers\PublicMediaController;
use App\Http\Controllers\PublicCalendarController;
use App\Http\Controllers\PrivateMediaController;
use App\Http\Controllers\VerificationController;
use App\Http\Controllers\SuperAdmin\OrganizerReviewController;
use App\Http\Controllers\SuperAdmin\CategoryController;
use App\Http\Controllers\SuperAdmin\UserStatusController;
use App\Http\Controllers\SuperAdmin\EventModerationController;

Route::get('/', [PublicDirectoryController::class, 'home'])->name('home');
Route::get('/masjid', [PublicDirectoryController::class, 'mosques'])->name('mosques.index');
Route::get('/masjid/{slug}', [PublicDirectoryController::class, 'mosque'])->name('mosques.show');
Route::get('/kajian', [PublicDirectoryController::class, 'events'])->name('events.index');
Route::get('/kajian/{slug}', [PublicDirectoryController::class, 'event'])->name('events.show');
Route::get('/kajian/{slug}/kalender.ics', [PublicCalendarController::class, 'show'])->name('events.ics');
Route::get('/media/logo/{slug}', [PublicMediaController::class, 'logo'])->name('media.logo');
Route::get('/media/poster/{slug}', [PublicMediaController::class, 'poster'])->name('media.poster');

Route::middleware(['auth', 'verified', 'role:organizer_admin'])
    ->get('/admin', fn () => view('admin.dashboard'))
    ->name('admin.dashboard');

Route::middleware(['auth', 'verified', 'role:organizer_admin'])->group(function (): void {
    Route::get('/admin/organizer', [OrganizerController::class, 'show'])->name('admin.organizer.show');
    Route::post('/admin/organizer', [OrganizerController::class, 'store'])->name('admin.organizer.store');
    Route::patch('/admin/organizer', [OrganizerController::class, 'update'])->name('admin.organizer.update');
    Route::get('/admin/verification', [VerificationController::class, 'show'])->name('admin.verification.show');
    Route::post('/admin/verification/submit', [VerificationController::class, 'submit'])->name('admin.verification.submit');
    Route::get('/admin/verification/documents/{type}', [VerificationController::class, 'document'])->name('admin.verification.document');
    Route::get('/admin/media/logo', [PrivateMediaController::class, 'ownLogo'])->name('admin.media.logo');
    Route::get('/admin/media/poster/{event}', [PrivateMediaController::class, 'ownPoster'])->name('admin.media.poster');
    Route::get('/admin/events', [EventController::class, 'index'])->name('admin.events.index');
    Route::get('/admin/events/create', [EventController::class, 'create'])->name('admin.events.create');
    Route::post('/admin/events', [EventController::class, 'store'])->name('admin.events.store');
    Route::get('/admin/events/{event}', [EventController::class, 'show'])->name('admin.events.show');
    Route::get('/admin/events/{event}/edit', [EventController::class, 'edit'])->name('admin.events.edit');
    Route::patch('/admin/events/{event}', [EventController::class, 'update'])->name('admin.events.update');
    Route::delete('/admin/events/{event}', [EventController::class, 'destroy'])->name('admin.events.destroy');
    Route::patch('/admin/events/{event}/publish', [EventController::class, 'publish'])->name('admin.events.publish');
    Route::patch('/admin/events/{event}/unpublish', [EventController::class, 'unpublish'])->name('admin.events.unpublish');
    Route::patch('/admin/events/{event}/status', [EventController::class, 'status'])->name('admin.events.status');
});

Route::middleware(['auth', 'role:super_admin'])
    ->get('/super-admin', fn () => view('super.dashboard'))
    ->name('super.dashboard');

Route::middleware(['auth', 'role:super_admin'])->prefix('super-admin')->name('super.')->group(function (): void {
    Route::get('/media/logo/{organizer}', [PrivateMediaController::class, 'reviewLogo'])->name('media.logo');
    Route::get('/media/poster/{event}', [PrivateMediaController::class, 'reviewPoster'])->name('media.poster');
    Route::get('/events', [EventModerationController::class, 'index'])->name('events.index');
    Route::patch('/events/{event}/hide', [EventModerationController::class, 'hide'])->name('events.hide');
    Route::patch('/events/{event}/unhide', [EventModerationController::class, 'unhide'])->name('events.unhide');
    Route::get('/organizers', [OrganizerReviewController::class, 'index'])->name('organizers.index');
    Route::get('/organizers/{organizer}', [OrganizerReviewController::class, 'show'])->name('organizers.show');
    Route::patch('/organizers/{organizer}/approve', [OrganizerReviewController::class, 'approve'])->name('organizers.approve');
    Route::patch('/organizers/{organizer}/reject', [OrganizerReviewController::class, 'reject'])->name('organizers.reject');
    Route::patch('/organizers/{organizer}/suspend', [OrganizerReviewController::class, 'suspend'])->name('organizers.suspend');
    Route::patch('/organizers/{organizer}/restore', [OrganizerReviewController::class, 'restore'])->name('organizers.restore');
    Route::get('/organizers/{organizer}/documents/{type}', [OrganizerReviewController::class, 'document'])->name('organizers.document');
    Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
    Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
    Route::patch('/categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
    Route::get('/users', [UserStatusController::class, 'index'])->name('users.index');
    Route::patch('/users/{user}/status', [UserStatusController::class, 'update'])->name('users.status');
});

if (app()->environment('local', 'testing')) {
    Route::view('/ui-preview', 'ui-preview');
    Route::view('/ui-preview/organizer', 'ui-preview-organizer');
    Route::view('/ui-preview/super-admin', 'ui-preview-super-admin');
}
