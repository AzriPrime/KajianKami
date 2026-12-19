<?php

namespace App\Enums;

enum ExecutionStatus: string
{
    case Scheduled = 'scheduled';
    case Postponed = 'postponed';
    case Canceled = 'canceled';
    case Completed = 'completed';
}
