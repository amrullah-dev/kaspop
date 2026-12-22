<?php

declare(strict_types=1);

namespace App\Services\Reports;

/** Menghitung path SVG donut pada viewBox 0 0 280 280, searah jarum jam dari atas. */
final class DonutChart
{
    private const CENTER = 140;

    private const OUTER_RADIUS = 110;

    private const INNER_RADIUS = 62;

    /**
     * @param  list<CategoryTotal>  $categories
     * @return list<string>
     */
    public static function paths(array $categories): array
    {
        $paths = [];
        $start = 0.0;

        foreach ($categories as $category) {
            $end = $start + $category->share;
            $paths[] = self::slice($start, $end);
            $start = $end;
        }

        return $paths;
    }

    private static function slice(float $start, float $end): string
    {
        // Busur SVG tidak bisa menggambar lingkaran penuh, jadi dibagi dua di tengah.
        $middle = ($start + $end) / 2;

        return sprintf(
            'M %s %s %s L %s %s %s Z',
            self::point($start, self::OUTER_RADIUS),
            self::arc($middle, self::OUTER_RADIUS, 1),
            self::arc($end, self::OUTER_RADIUS, 1),
            self::point($end, self::INNER_RADIUS),
            self::arc($middle, self::INNER_RADIUS, 0),
            self::arc($start, self::INNER_RADIUS, 0),
        );
    }

    private static function arc(float $to, int $radius, int $sweep): string
    {
        return sprintf('A %d %d 0 0 %d %s', $radius, $radius, $sweep, self::point($to, $radius));
    }

    private static function point(float $turn, int $radius): string
    {
        $angle = 2 * M_PI * $turn;

        return sprintf('%.2F %.2F', self::CENTER + $radius * sin($angle), self::CENTER - $radius * cos($angle));
    }
}
