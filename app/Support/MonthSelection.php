<?php

declare(strict_types=1);

namespace App\Support;

use Carbon\CarbonImmutable;

/** Bulan yang dipilih lewat URL (?month=2026-12). */
final readonly class MonthSelection
{
    private function __construct(public CarbonImmutable $month) {}

    /** Nilai yang tidak valid atau di masa depan kembali ke bulan berjalan. */
    public static function fromQuery(mixed $value): self
    {
        $current = CarbonImmutable::today()->startOfMonth();

        if (! is_string($value) || preg_match('/^20\d{2}-(0[1-9]|1[0-2])$/', $value) !== 1) {
            return new self($current);
        }

        $month = CarbonImmutable::parse($value.'-01');

        return new self($month->greaterThan($current) ? $current : $month);
    }

    public function key(): string
    {
        return $this->month->format('Y-m');
    }

    public function label(): string
    {
        return $this->month->translatedFormat('F Y');
    }

    public function previousKey(): string
    {
        return $this->month->subMonth()->format('Y-m');
    }

    public function nextKey(): ?string
    {
        $next = $this->month->addMonth();

        return $next->isFuture() ? null : $next->format('Y-m');
    }
}
