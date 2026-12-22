<?php

declare(strict_types=1);

namespace App\Enums;

enum BudgetStatus: string
{
    case Safe = 'safe';
    case Warning = 'warning';
    case Exceeded = 'exceeded';

    public static function fromUsage(float $usage): self
    {
        return match (true) {
            $usage > 1 => self::Exceeded,
            $usage >= 0.8 => self::Warning,
            default => self::Safe,
        };
    }

    public function label(): string
    {
        return match ($this) {
            self::Safe => 'Aman',
            self::Warning => 'Waspada',
            self::Exceeded => 'Terlampaui',
        };
    }
}
