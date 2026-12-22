<?php

declare(strict_types=1);

namespace App\Services\Reports;

use App\Enums\BudgetStatus;

final readonly class BudgetUsage
{
    /** Bisa lebih dari 1 jika budget terlampaui. */
    public float $usage;

    /** Negatif jika budget terlampaui. */
    public int $remaining;

    public BudgetStatus $status;

    public function __construct(public int $amount, public int $spent)
    {
        $this->usage = $spent / $amount;
        $this->remaining = $amount - $spent;
        $this->status = BudgetStatus::fromUsage($this->usage);
    }
}
