<?php

namespace App\Http\Requests;

use App\Enums\OrganizerType;
use App\Rules\GoogleMapsUrl;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreOrganizerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', \App\Models\Organizer::class);
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['is_contact_public' => $this->boolean('is_contact_public')]);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:200'],
            'type' => ['required', Rule::enum(OrganizerType::class)],
            'description' => ['nullable', 'string'],
            'province' => ['required', 'string', 'max:100'],
            'city' => ['required', 'string', 'max:100'],
            'district' => ['nullable', 'string', 'max:100'],
            'address' => ['required', 'string'],
            'contact' => ['nullable', 'string', 'max:100'],
            'is_contact_public' => ['boolean'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90', 'required_with:longitude'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180', 'required_with:latitude'],
            'google_maps_url' => ['nullable', 'url', 'max:2048', new GoogleMapsUrl],
            'logo' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'extensions:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }
}
