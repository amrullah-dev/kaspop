<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Enums\BudgetStatus;
use App\Enums\SavingsStatus;
use App\Services\Reports\BudgetUsage;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class ReportStatusTest extends TestCase
{
    #[DataProvider('savingsRates')]
    public function test_savings_status_thresholds(float $rate, SavingsStatus $expected): void
    {
        $this->assertSame($expected, SavingsStatus::fromRate($rate));
    }

    /** @return array<string, array{float, SavingsStatus}> */
    public static function savingsRates(): array
    {
        return [
            'exactly 20%' => [0.2, SavingsStatus::Healthy],
            'just below 20%' => [0.199, SavingsStatus::Warning],
            'zero' => [0.0, SavingsStatus::Warning],
            'negative' => [-0.01, SavingsStatus::Deficit],
        ];
    }

    #[DataProvider('budgetSpending')]
    public function test_budget_status_thresholds(int $spent, BudgetStatus $expected, int $remaining): void
    {
        $usage = new BudgetUsage(amount: 1_000, spent: $spent);

        $this->assertSame($expected, $usage->status);
        $this->assertSame($remaining, $usage->remaining);
    }

    /** @return array<string, array{int, BudgetStatus, int}> */
    public static function budgetSpending(): array
    {
        return [
            'below 80%' => [799, BudgetStatus::Safe, 201],
            'exactly 80%' => [800, BudgetStatus::Warning, 200],
            'exactly 100%' => [1_000, BudgetStatus::Warning, 0],
            'above 100%' => [1_001, BudgetStatus::Exceeded, -1],
        ];
    }
}
