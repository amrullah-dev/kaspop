<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\BudgetStatus;
use App\Enums\SavingsStatus;
use App\Models\Budget;
use App\Models\Category;
use App\Models\Transaction;
use App\Services\MonthlyReportService;
use App\Services\Reports\MonthlyReport;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class MonthlyReportServiceTest extends TestCase
{
    use RefreshDatabase;

    private Category $salary;

    private Category $food;

    private Category $transport;

    protected function setUp(): void
    {
        parent::setUp();

        $this->travelTo(CarbonImmutable::parse('2027-01-10 09:00'));
        $this->salary = Category::factory()->income()->create(['name' => 'Gaji']);
        $this->food = Category::factory()->create(['name' => 'Makan & Kopi']);
        $this->transport = Category::factory()->create(['name' => 'Transport']);
    }

    public function test_totals_and_comparison_with_previous_month(): void
    {
        $this->record($this->salary, 5_000_000, '2026-11-30');
        $this->record($this->food, 2_100_000, '2026-11-01');
        $this->record($this->salary, 6_500_000, '2026-12-01');
        $this->record($this->food, 1_650_000, '2026-12-31');
        $this->record($this->food, 999_000, '2027-01-01');

        $report = $this->report('2026-12');

        $this->assertSame(6_500_000, $report->income);
        $this->assertSame(1_650_000, $report->expense);
        $this->assertSame(4_850_000, $report->net);
        $this->assertSame(2_900_000, $report->previousNet);
        $this->assertEqualsWithDelta(0.746, $report->savingsRate, 0.001);
        $this->assertSame(SavingsStatus::Healthy, $report->savingsStatus);
        $this->assertEqualsWithDelta(0.672, $report->netChange, 0.001);
        $this->assertEqualsWithDelta(-0.214, $report->expenseChange, 0.001);
        $this->assertSame(53_226, $report->averageDailyExpense);
        $this->assertSame(70_000, $report->previousAverageDailyExpense);
    }

    public function test_current_month_average_uses_elapsed_days(): void
    {
        $this->record($this->food, 100_000, '2027-01-05');

        $this->assertSame(10_000, $this->report('2027-01')->averageDailyExpense);
    }

    public function test_future_month_has_no_average(): void
    {
        $this->assertNull($this->report('2027-02')->averageDailyExpense);
    }

    public function test_empty_month_has_no_ratios(): void
    {
        $report = $this->report('2026-12');

        $this->assertSame(0, $report->net);
        $this->assertNull($report->savingsRate);
        $this->assertNull($report->savingsStatus);
        $this->assertNull($report->netChange);
        $this->assertNull($report->expenseChange);
        $this->assertNull($report->budget);
        $this->assertSame([], $report->categories);
        $this->assertCount(4, $report->weeks);
    }

    public function test_change_is_hidden_when_previous_net_is_negative(): void
    {
        $this->record($this->food, 100_000, '2026-11-10');
        $this->record($this->salary, 100_000, '2026-12-10');

        $this->assertNull($this->report('2026-12')->netChange);
    }

    public function test_expense_categories_are_sorted_with_shares(): void
    {
        $this->record($this->salary, 900_000, '2026-12-01');
        $this->record($this->transport, 250_000, '2026-12-02');
        $this->record($this->food, 500_000, '2026-12-03');
        $this->record($this->food, 250_000, '2026-12-04');

        [$first, $second] = $this->report('2026-12')->categories;

        $this->assertSame(['Makan & Kopi', 750_000, 0.75], [$first->name, $first->amount, $first->share]);
        $this->assertSame(['Transport', 250_000, 0.25], [$second->name, $second->amount, $second->share]);
    }

    public function test_week_boundaries(): void
    {
        foreach ([1 => 1, 7 => 2, 8 => 4, 14 => 8, 15 => 16, 21 => 32, 22 => 64, 31 => 128] as $day => $amount) {
            $this->record($this->food, $amount, sprintf('2026-12-%02d', $day));
        }
        $this->record($this->salary, 1_000, '2026-12-08');

        $weeks = $this->report('2026-12')->weeks;

        $this->assertSame([3, 12, 48, 192], array_column($weeks, 'expense'));
        $this->assertSame([0, 1_000, 0, 0], array_column($weeks, 'income'));
    }

    public function test_budget_falls_back_to_latest_earlier_month(): void
    {
        Budget::create(['month' => '2026-10-01', 'amount' => 3_000_000]);
        Budget::create(['month' => '2027-01-01', 'amount' => 9_000_000]);
        $this->record($this->food, 1_650_000, '2026-12-05');

        $budget = $this->report('2026-12')->budget;

        $this->assertSame(3_000_000, $budget?->amount);
        $this->assertSame(1_350_000, $budget->remaining);
        $this->assertSame(0.55, $budget->usage);
        $this->assertSame(BudgetStatus::Safe, $budget->status);
        $this->assertNull($this->report('2026-09')->budget);
    }

    private function record(Category $category, int $amount, string $date): void
    {
        Transaction::factory()->for($category)->create([
            'type' => $category->type,
            'amount' => $amount,
            'date' => $date,
        ]);
    }

    private function report(string $month): MonthlyReport
    {
        return app(MonthlyReportService::class)->forMonth(CarbonImmutable::parse($month.'-01'));
    }
}
