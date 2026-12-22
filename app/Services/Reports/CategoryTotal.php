<?php

declare(strict_types=1);

namespace App\Services\Reports;

final readonly class CategoryTotal
{
    public function __construct(
        public int $categoryId,
        public string $name,
        public string $icon,
        public int $amount,
        public float $share,
    ) {}
}
