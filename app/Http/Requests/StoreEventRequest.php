<?php

namespace App\Http\Requests;

use App\Enums\EventMode;
use App\Models\Event;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreEventRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', Event::class);
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['is_contact_public' => $this->boolean('is_contact_public')]);
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:200'],
            'theme' => ['nullable', 'string', 'max:200'],
            'description' => ['nullable', 'string'],
            'speaker' => ['nullable', 'string', 'max:200'],
            'starts_at' => ['required', 'date_format:Y-m-d\TH:i'],
            'ends_at' => ['nullable', 'date_format:Y-m-d\TH:i'],
            'mode' => ['required', Rule::enum(EventMode::class)],
            'venue' => ['nullable', 'string', 'max:255'],
            'map_url' => ['nullable', 'url', 'max:2048'],
            'latitude' => ['nullable', 'required_with:longitude', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'required_with:latitude', 'numeric', 'between:-180,180'],
            'online_url' => ['nullable', 'url', 'max:2048'],
            'contact' => ['nullable', 'string', 'max:100'],
            'is_contact_public' => ['boolean'],
            'poster' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'extensions:jpg,jpeg,png,webp', 'max:5120'],
            'category_ids' => ['sometimes', 'array'],
            'category_ids.*' => ['integer', 'distinct', 'exists:categories,id'],
        ];
    }
}
