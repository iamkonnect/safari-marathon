<?php

namespace App\Enums;

enum UserRole: string
{
    case SuperAdmin = 'super_admin';
    case Organiser = 'organiser';
    case Finance = 'finance';
    case Volunteer = 'volunteer';
    case Partner = 'partner';

    public function label(): string
    {
        return match ($this) {
            self::SuperAdmin => 'Super admin',
            self::Organiser => 'Organiser',
            self::Finance => 'Finance',
            self::Volunteer => 'Check-in volunteer',
            self::Partner => 'Partner (view only)',
        };
    }
}
