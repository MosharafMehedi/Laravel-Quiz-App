<?php

namespace App\Enums;

enum UserRole: string
{
    case Admin = 'admin';
    case User = 'user';

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'অ্যাডমিন',
            self::User => 'সাধারণ ব্যবহারকারী',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}