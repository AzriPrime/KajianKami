<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Response;

class PublicCalendarController
{
    public function show(string $slug): Response
    {
        $event = Event::publicEligible()->with('organizer')->where('slug', $slug)->firstOrFail();
        $lines = [
            'BEGIN:VCALENDAR',
            'VERSION:2.0',
            'PRODID:-//KajianKami//KajianKami MVP//ID',
            'CALSCALE:GREGORIAN',
            'BEGIN:VEVENT',
            'UID:event-'.$event->id.'@kajiankami.local',
            'DTSTAMP:'.now()->utc()->format('Ymd\THis\Z'),
            'DTSTART:'.$event->starts_at->utc()->format('Ymd\THis\Z'),
            'SUMMARY:'.$this->escape((config('demo.enabled') && !str_starts_with($event->title, '[Demo]') ? '[Demo] ' : '').$event->title),
            'DESCRIPTION:'.$this->escape($event->organizer->name),
            'URL:'.route('events.show', $event->slug),
        ];
        if ($event->ends_at) {
            $lines[] = 'DTEND:'.$event->ends_at->utc()->format('Ymd\THis\Z');
        }
        if ($event->venue) {
            $lines[] = 'LOCATION:'.$this->escape($event->venue);
        }
        $lines[] = 'END:VEVENT';
        $lines[] = 'END:VCALENDAR';

        return response(implode("\r\n", $lines)."\r\n", 200, [
            'Content-Type' => 'text/calendar; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="kajian-'.$event->slug.'.ics"',
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    private function escape(string $value): string
    {
        return str_replace(["\\", "\r\n", "\n", "\r", ';', ','], ['\\\\', '\\n', '\\n', '\\n', '\\;', '\\,'], $value);
    }
}
