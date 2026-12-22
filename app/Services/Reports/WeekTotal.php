<?php

declare(strict_types=1);

namespace App\Services\Reports;

final readonly class WeekTotal
{
    public function __construct(
        public int $week,
        public int $income,
        public int $expense,
    ) {}
}
