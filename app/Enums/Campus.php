<?php

namespace App\Enums;

/**
 * The two UPSI campuses.
 */
enum Campus: string
{
    case Ksas = 'KSAS';
    case Ksajs = 'KSAJS';

    /**
     * Full campus name, e.g. "Kampus Sultan Azlan Shah".
     */
    public function fullName(): string
    {
        return match ($this) {
            self::Ksas => 'Kampus Sultan Azlan Shah',
            self::Ksajs => 'Kampus Sultan Abdul Jalil Shah',
        };
    }

    /**
     * Short label for badges and filters, e.g. "KSAS · Kampus Baru".
     */
    public function label(): string
    {
        return match ($this) {
            self::Ksas => 'KSAS · Kampus Baru',
            self::Ksajs => 'KSAJS · Kampus Lama',
        };
    }
}
