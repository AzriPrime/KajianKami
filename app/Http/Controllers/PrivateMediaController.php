<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Organizer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class PrivateMediaController
{
    public function ownLogo(Request $request): BinaryFileResponse
    {
        $organizer = $request->user()->organizer()->firstOrFail();
        return $this->deliver($organizer->logo_path);
    }

    public function ownPoster(Request $request, int $event): BinaryFileResponse
    {
        $organizer = $request->user()->organizer()->firstOrFail();
        $model = Event::where('organizer_id', $organizer->id)->findOrFail($event);
        return $this->deliver($model->poster_path);
    }

    public function reviewLogo(int $organizer): BinaryFileResponse
    {
        return $this->deliver(Organizer::findOrFail($organizer)->logo_path);
    }

    public function reviewPoster(int $event): BinaryFileResponse
    {
        return $this->deliver(Event::findOrFail($event)->poster_path);
    }

    private function deliver(?string $path): BinaryFileResponse
    {
        abort_unless($path && Storage::disk('media')->exists($path), 404);
        return response()->file(Storage::disk('media')->path($path), [
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
