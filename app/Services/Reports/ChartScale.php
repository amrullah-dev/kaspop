<?php

declare(strict_types=1);

namespace App\Services\Reports;

/** Skala sumbu Y dengan tiga interval bulat, mengikuti nilai terbesar. */
final readonly class ChartScale
{
    private const INTERVALS = 3;

    /** Supaya nominal yang sangat kecil tetap terlihat. */
    private const MIN_VISIBLE_PERCENT = 2.0;

    private function __construct(private int $step) {}

    /** @param list<WeekTotal> $weeks */
    public static function forWeeks(array $weeks): self
    {
        $max = max(1, ...array_column($weeks, 'income'), ...array_column($weeks, 'expense'));
        $rawStep = $max / self::INTERVALS;
        $magnitude = 10 ** floor(log10($rawStep));

        foreach ([1, 2, 2.5, 5, 10] as $multiplier) {
            $step = (int) ceil($multiplier * $magnitude);

            if ($step * self::INTERVALS >= $max) {
                return new self($step);
            }
        }

        return new self((int) ceil($rawStep));
    }

    /** @return list<int> Dari yang terbesar ke nol. */
    public function ticks(): array
    {
        return array_map(fn (int $index): int => $index * $this->step, range(self::INTERVALS, 0));
    }

    public function percentOf(int $amount): float
    {
        return max(self::MIN_VISIBLE_PERCENT, round($amount / ($this->step * self::INTERVALS) * 100, 2));
    }
}
