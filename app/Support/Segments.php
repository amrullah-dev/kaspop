<?php

declare(strict_types=1);

namespace App\Support;

final class Segments
{
    public const COUNT = 10;

    /** Jumlah kotak terisi, dibulatkan ke atas dan berhenti di 10. */
    public static function filled(float $ratio): int
    {
        return min(self::COUNT, (int) ceil(round($ratio * self::COUNT, 4)));
    }
}
