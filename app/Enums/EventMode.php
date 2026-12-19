<?php

namespace App\Enums;

enum EventMode: string
{
    case Offline = 'offline';
    case Online = 'online';
    case Hybrid = 'hybrid';
}
