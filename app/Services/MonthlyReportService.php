<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\TransactionType;
use App\Models\Budget;
use App\Models\Transaction;
use App\Services\Reports\BudgetUsage;
use App\Services\Reports\CategoryTotal;
use App\Services\Reports\MonthlyReport;
use App\Services\Reports\WeekTotal;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;

final class MonthlyReportService
{
    private const WEEKS = 4;

    public function forMonth(CarbonImmutable $month): MonthlyReport
    {
        $month = $month->startOfMonth();
        $previousMonth = $month->subMonth();

        $totals = $this->totalsByType($month);
        $previousTotals = $this->totalsByType($previousMonth);

        return new MonthlyReport(
            month: $month,
            income: $totals['income'],
            expense: $totals['expense'],
            previousIncome: $previousTotals['income'],
            previousExpense: $previousTotals['expense'],
            countedDays: $this->countedDays($month),
            averageDailyExpense: $this->averagePerDay($totals['expense'], $month),
            previousAverageDailyExpense: $this->averagePerDay($previousTotals['expense'], $previousMonth),
            categories: $this->expenseCategories($month, $totals['expense']),
            weeks: $this->weeks($month),
            budget: $this->budgetUsage($month, $totals['expense']),
        );
    }

    /** @return array{income: int, expense: int} */
    private function totalsByType(CarbonImmutable $month): array
    {
        $totals = Transaction::query()->inMonth($month)
            ->toBase()
            ->selectRaw('type, SUM(amount) AS total')
            ->groupBy('type')
            ->pluck('total', 'type');

        return [
            'income' => (int) $totals->get(TransactionType::Income->value, 0),
            'expense' => (int) $totals->get(TransactionType::Expense->value, 0),
        ];
    }

    /** @return list<CategoryTotal> */
    private function expenseCategories(CarbonImmutable $month, int $totalExpense): array
    {
        return Transaction::query()->inMonth($month)
            ->toBase()
            ->join('categories', 'categories.id', '=', 'transactions.category_id')
            ->where('transactions.type', TransactionType::Expense->value)
            ->groupBy('categories.id', 'categories.name', 'categories.icon')
            ->selectRaw('categories.id, categories.name, categories.icon, SUM(transactions.amount) AS total')
            ->orderByDesc('total')
            ->orderBy('categories.name')
            ->get()
            ->map(fn (object $row): CategoryTotal => new CategoryTotal(
                categoryId: (int) $row->id,
                name: $row->name,
                icon: $row->icon,
                amount: (int) $row->total,
                share: (int) $row->total / $totalExpense,
            ))
            ->values()
            ->all();
    }

    /** @return list<WeekTotal> */
    private function weeks(CarbonImmutable $month): array
    {
        /** @var Collection<string, Collection<int, object>> $rowsByType */
        $rowsByType = Transaction::query()->inMonth($month)
            ->toBase()
            ->selectRaw('type, DAYOFMONTH(date) AS day, SUM(amount) AS total')
            ->groupByRaw('type, DAYOFMONTH(date)')
            ->get()
            ->groupBy('type');

        $sum = fn (TransactionType $type, int $week): int => (int) $rowsByType
            ->get($type->value, collect())
            ->filter(fn (object $row): bool => $this->weekOf((int) $row->day) === $week)
            ->sum(fn (object $row): int => (int) $row->total);

        return array_map(
            fn (int $week): WeekTotal => new WeekTotal(
                week: $week,
                income: $sum(TransactionType::Income, $week),
                expense: $sum(TransactionType::Expense, $week),
            ),
            range(1, self::WEEKS),
        );
    }

    /** Tanggal 22 sampai akhir bulan masuk minggu ke-4. */
    private function weekOf(int $day): int
    {
        return min(self::WEEKS, intdiv($day - 1, 7) + 1);
    }

    private function averagePerDay(int $expense, CarbonImmutable $month): ?int
    {
        $days = $this->countedDays($month);

        return $days === 0 ? null : (int) round($expense / $days);
    }

    /** Hari yang sudah lewat, termasuk hari ini. Nol untuk bulan di masa depan. */
    private function countedDays(CarbonImmutable $month): int
    {
        $today = CarbonImmutable::today();

        return match (true) {
            $month->greaterThan($today) => 0,
            $month->isSameMonth($today) => $today->day,
            default => $month->daysInMonth,
        };
    }

    private function budgetUsage(CarbonImmutable $month, int $expense): ?BudgetUsage
    {
        $budget = Budget::query()
            ->where('month', '<=', $month->toDateString())
            ->orderByDesc('month')
            ->first();

        return $budget === null ? null : new BudgetUsage($budget->amount, $expense);
    }
}
