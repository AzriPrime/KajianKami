<?php

namespace App\Support;

class AuditReason
{
    public static function metadata(?string $reason): array
    {
        $recorded = filled($reason);

        return [
            'reason_recorded' => $recorded,
            'reason_fingerprint' => $recorded
                ? hash_hmac('sha256', $reason, (string) config('app.key'))
                : null,
        ];
    }
}
