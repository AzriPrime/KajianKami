<?php

namespace App\Http\Requests;

use App\Models\Event;

class UpdateEventRequest extends StoreEventRequest
{
    public function authorize(): bool
    {
        $organizer = $this->user()->organizer()->first();
        abort_unless($organizer, 404);
        $event = Event::where('organizer_id', $organizer->id)->findOrFail((int) $this->route('event'));

        return $this->user()->can('update', $event);
    }
}
