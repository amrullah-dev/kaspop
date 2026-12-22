<?php

declare(strict_types=1);

namespace App\Enums;

enum HistoryFilter: string
{
    case All = 'all';
    case Income = 'income';
    case Expense = 'expense';
    case Largest = 'largest';

    public function label(): string
    {
        return match ($this) {
            self::All => 'Semua',
            self::Income => TransactionType::Income->label(),
            self::Expense => TransactionType::Expense->label(),
            self::Largest => 'Terbesar',
        };
    }

    public function type(): ?TransactionType
    {
        return match ($this) {
            self::Income => TransactionType::Income,
            self::Expense => TransactionType::Expense,
            default => null,
        };
    }
}
