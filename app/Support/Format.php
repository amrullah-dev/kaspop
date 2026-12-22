<?php

declare(strict_types=1);

namespace App\Support;

final class Format
{
    public static function rupiah(int $amount): string
    {
        return ($amount < 0 ? '-' : '').'Rp '.number_format(abs($amount), 0, ',', '.');
    }

    /** Untuk label sumbu grafik: 500rb, 2,5jt, 1M. */
    public static function compactRupiah(int $amount): string
    {
        [$divisor, $suffix] = match (true) {
            $amount >= 1_000_000_000 => [1_000_000_000, 'M'],
            $amount >= 1_000_000 => [1_000_000, 'jt'],
            $amount >= 1_000 => [1_000, 'rb'],
            default => [1, ''],
        };

        return self::decimal($amount / $divisor, 2).$suffix;
    }

    /** Menerima pecahan: 0.124 menjadi 12,4%. */
    public static function percent(float $ratio): string
    {
        return self::decimal($ratio * 100, 1).'%';
    }

    public static function signedPercent(float $ratio): string
    {
        return ($ratio > 0 ? '+' : '').self::percent($ratio);
    }

    private static function decimal(float $value, int $maxDecimals): string
    {
        $formatted = number_format($value, $maxDecimals, ',', '.');

        return rtrim(rtrim($formatted, '0'), ',');
    }
}
