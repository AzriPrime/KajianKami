<?php

namespace App\Support;

use App\Models\Organizer;
use App\Rules\GoogleMapsUrl;
use Illuminate\Support\Facades\Storage;

class VerificationEvidence
{
    public static function isComplete(Organizer $organizer): bool
    {
        return filled($organizer->ktp_path)
            && filled($organizer->sk_takmir_path)
            && $organizer->latitude !== null
            && $organizer->longitude !== null
            && GoogleMapsUrl::isValid($organizer->google_maps_url)
            && Storage::disk('verification')->exists($organizer->ktp_path)
            && Storage::disk('verification')->exists($organizer->sk_takmir_path);
    }
}
