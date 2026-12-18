<?php

namespace App\Enums;

/**
 * How a user wants the pages to look: the normal light look or dark mode.
 */
enum Theme: string
{
    case Light = 'light';
    case Dark = 'dark';

    public function label(): string
    {
        return match ($this) {
            self::Light => 'Light mode',
            self::Dark => 'Dark mode',
        };
    }
}
