<?php

namespace App\Enums;

enum PositionLevel: string
{
    case National = 'national';
    case Regional = 'regional';
    case Provincial = 'provincial';
    case City = 'city';
    case Municipal = 'municipal';
    case Barangay = 'barangay';

    public function label(): string
    {
        return match ($this) {
            self::National => 'National',
            self::Regional => 'Regional',
            self::Provincial => 'Provincial',
            self::City => 'City',
            self::Municipal => 'Municipal',
            self::Barangay => 'Barangay',
        };
    }
}
