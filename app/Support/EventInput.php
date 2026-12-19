<?php

namespace App\Support;

use App\Enums\EventMode;
use App\Models\Category;
use App\Models\Event;
use Illuminate\Support\Carbon;
use Illuminate\Validation\ValidationException;

class EventInput
{
    public static function normalize(array $input): array
    {
        $start = Carbon::createFromFormat('Y-m-d\TH:i', $input['starts_at'], 'Asia/Makassar')->utc();
        $end = ! empty($input['ends_at'])
            ? Carbon::createFromFormat('Y-m-d\TH:i', $input['ends_at'], 'Asia/Makassar')->utc()
            : null;
        if ($end && $end->lessThan($start)) {
            throw ValidationException::withMessages(['ends_at' => 'Waktu selesai tidak boleh sebelum mulai.']);
        }
        $input['starts_at'] = $start;
        $input['ends_at'] = $end;

        return $input;
    }

    public static function assertCategories(array $ids, ?Event $event = null): void
    {
        $existing = $event?->categories()->pluck('categories.id')->all() ?? [];
        // Keep the active check and pivot write in one transaction. Category updates
        // take the same row lock, so a concurrent deactivation is serialized.
        $inactive = Category::whereIn('id', $ids)->orderBy('id')->lockForUpdate()->get()
            ->filter(fn (Category $category) => ! $category->is_active)
            ->pluck('id')->all();
        foreach ($inactive as $id) {
            if (! in_array($id, $existing, true)) {
                throw ValidationException::withMessages(['category_ids' => 'Kategori tidak aktif tidak dapat ditambahkan.']);
            }
        }
    }

    public static function assertPublishable(Event $event): void
    {
        $mode = EventMode::from($event->mode);
        $physical = filled($event->venue);
        $online = filled($event->online_url);
        $valid = match ($mode) {
            EventMode::Offline => $physical,
            EventMode::Online => $online,
            EventMode::Hybrid => $physical && $online,
        };
        if (! $valid) {
            throw ValidationException::withMessages(['mode' => 'Lokasi fisik atau tautan online belum lengkap untuk mode kegiatan.']);
        }
    }
}
