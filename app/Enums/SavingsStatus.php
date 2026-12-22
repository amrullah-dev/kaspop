<?php

declare(strict_types=1);

namespace App\Enums;

enum SavingsStatus: string
{
    case Healthy = 'healthy';
    case Warning = 'warning';
    case Deficit = 'deficit';

    public static function fromRate(float $rate): self
    {
        return match (true) {
            $rate < 0 => self::Deficit,
            $rate < 0.2 => self::Warning,
            default => self::Healthy,
        };
    }

    public function label(): string
    {
        return match ($this) {
            self::Healthy => 'SEHAT',
            self::Warning => 'WASPADA',
            self::Deficit => 'DEFISIT',
        };
    }
}
