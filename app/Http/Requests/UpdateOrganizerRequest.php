<?php

namespace App\Http\Requests;

use App\Models\Organizer;

class UpdateOrganizerRequest extends StoreOrganizerRequest
{
    public function authorize(): bool
    {
        $organizer = $this->user()->organizer()->first();

        return $organizer instanceof Organizer && $this->user()->can('update', $organizer);
    }

    public function rules(): array
    {
        return array_merge(parent::rules(), [
            'ktp' => ['nullable', 'file', 'mimes:jpg,jpeg,png', 'extensions:jpg,jpeg,png', 'max:2048'],
            'sk_takmir' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'extensions:pdf,jpg,jpeg,png', 'max:5120'],
        ]);
    }
}
