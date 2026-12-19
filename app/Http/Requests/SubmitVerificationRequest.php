<?php

namespace App\Http\Requests;

use App\Models\Organizer;
use App\Rules\GoogleMapsUrl;
use Illuminate\Foundation\Http\FormRequest;

class SubmitVerificationRequest extends FormRequest
{
    public function authorize(): bool
    {
        $organizer = $this->user()->organizer()->first();

        return $organizer instanceof Organizer && $this->user()->can('submitVerification', $organizer);
    }

    public function rules(): array
    {
        return [
            'ktp' => ['nullable', 'file', 'mimes:jpg,jpeg,png', 'extensions:jpg,jpeg,png', 'max:2048'],
            'sk_takmir' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'extensions:pdf,jpg,jpeg,png', 'max:5120'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90', 'required_with:longitude'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180', 'required_with:latitude'],
            'google_maps_url' => ['nullable', 'url', 'max:2048', new GoogleMapsUrl],
        ];
    }
}
