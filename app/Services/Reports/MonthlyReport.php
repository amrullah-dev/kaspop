<?php

declare(strict_types=1);

namespace App\Services\Reports;

use App\Enums\SavingsStatus;
use Carbon\CarbonImmutable;

/**
 * Semua rasio berupa pecahan (0.42 = 42%). Null berarti tidak bisa dihitung
 * karena pembaginya nol, atau pembandingnya nol/negatif.
 */
final readonly class MonthlyReport
{
    public int $net;

    public int $previousNet;

    public ?float $savingsRate;

    public ?SavingsStatus $savingsStatus;

    public ?float $netChange;

    public ?float $expenseChange;

    /** Pengeluaran bulan ini dibagi bulan lalu. */
    public ?float $expenseRatio;

    /**
     * @param  list<CategoryTotal>  $categories  Kategori pengeluaran, terbesar lebih dulu.
     * @param  list<WeekTotal>  $weeks  Selalu empat minggu.
     */
    public function __construct(
        public CarbonImmutable $month,
        public int $income,
        public int $expense,
        public int $previousIncome,
        public int $previousExpense,
        public int $countedDays,
        public ?int $averageDailyExpense,
        public ?int $previousAverageDailyExpense,
        public array $categories,
        public array $weeks,
        public ?BudgetUsage $budget,
    ) {
        $this->net = $income - $expense;
        $this->previousNet = $previousIncome - $previousExpense;
        $this->savingsRate = $income > 0 ? $this->net / $income : null;
        $this->savingsStatus = $this->savingsRate === null ? null : SavingsStatus::fromRate($this->savingsRate);
        $this->netChange = self::change($this->net, $this->previousNet);
        $this->expenseChange = self::change($expense, $previousExpense);
        $this->expenseRatio = $previousExpense > 0 ? $expense / $previousExpense : null;
    }

    /** Bulan berjalan belum lengkap, jadi perbandingannya masih bisa berubah. */
    public function isInProgress(): bool
    {
        return $this->countedDays < $this->month->daysInMonth;
    }

    private static function change(int $current, int $previous): ?float
    {
        return $previous > 0 ? ($current - $previous) / $previous : null;
    }
}
