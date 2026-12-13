<?php

namespace App\Enums;

enum CandidateStatus: string
{
    case Active = 'active';
    case Inactive = 'inactive';
    case Withdrawn = 'withdrawn';
    case Disqualified = 'disqualified';

    public function label(): string
    {
        return match ($this) {
            self::Active => 'Active',
            self::Inactive => 'Inactive',
            self::Withdrawn => 'Withdrawn',
            self::Disqualified => 'Disqualified',
        };
    }
}
