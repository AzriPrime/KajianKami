<?php

namespace App\Enums;

enum ModerationStatus: string
{
    case Visible = 'visible';
    case Hidden = 'hidden';
}
