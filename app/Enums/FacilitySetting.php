<?php

namespace App\Enums;

/**
 * Whether a facility is inside a building or in the open.
 */
enum FacilitySetting: string
{
    case Indoor = 'indoor';
    case Outdoor = 'outdoor';

    public function label(): string
    {
        return match ($this) {
            self::Indoor => __('Indoor'),
            self::Outdoor => __('Outdoor'),
        };
    }
}
