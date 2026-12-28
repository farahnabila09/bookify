<?php

namespace App\Enums;

/**
 * The language a student reads BOOKIFY in.
 */
enum Language: string
{
    case English = 'en';
    case Malay = 'ms';

    /**
     * The language's name, written in that language.
     */
    public function label(): string
    {
        return match ($this) {
            self::English => 'English',
            self::Malay => 'Bahasa Melayu',
        };
    }
}
