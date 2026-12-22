<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Services\Reports\CategoryTotal;
use App\Services\Reports\DonutChart;
use PHPUnit\Framework\TestCase;

final class DonutChartTest extends TestCase
{
    public function test_slices_continue_from_each_other(): void
    {
        [$first, $second] = DonutChart::paths([$this->category(0.25), $this->category(0.75)]);

        $this->assertStringStartsWith('M 140.00 30.00 ', $first);
        $this->assertStringContainsString('250.00 140.00 L', $first);
        $this->assertStringStartsWith('M 250.00 140.00 ', $second);
    }

    public function test_single_category_draws_a_full_ring(): void
    {
        [$path] = DonutChart::paths([$this->category(1.0)]);

        $this->assertStringContainsString('140.00 250.00', $path);
        $this->assertStringContainsString('140.00 202.00', $path);
    }

    private function category(float $share): CategoryTotal
    {
        return new CategoryTotal(categoryId: 1, name: 'Contoh', icon: 'category', amount: 1, share: $share);
    }
}
