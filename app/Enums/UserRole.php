<?php

namespace App\Enums;

enum UserRole: string
{
    case OrganizerAdmin = 'organizer_admin';
    case SuperAdmin = 'super_admin';
}
