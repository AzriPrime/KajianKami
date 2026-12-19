<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Organizer;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class PublicMediaController
{
    public function logo(string $slug): BinaryFileResponse
    {
        $organizer = Organizer::publicEligible()->where('slug', $slug)->firstOrFail();
        return $this->deliver($organizer->logo_path);
    }

    public function poster(string $slug): BinaryFileResponse
    {
        $event = Event::publicEligible()->where('slug', $slug)->firstOrFail();
        return $this->deliver($event->poster_path);
    }

    private function deliver(?string $path): BinaryFileResponse
    {
        abort_unless($path && Storage::disk('media')->exists($path), 404);
        return response()->file(Storage::disk('media')->path($path), [
            'Cache-Control' => 'no-store, private',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
