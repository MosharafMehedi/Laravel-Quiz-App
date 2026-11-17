<?php

namespace App\Enums;

enum AttemptStatus: string
{
    case InProgress = 'in_progress';
    case Completed = 'completed';
    case Expired = 'expired';

    public function label(): string
    {
        return match ($this) {
            self::InProgress => 'চলমান',
            self::Completed => 'সম্পন্ন',
            self::Expired => 'মেয়াদ শেষ',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}