<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\HistoryFilter;
use App\Models\Transaction;
use Carbon\CarbonImmutable;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

final class TransactionHistory
{
    private const PER_PAGE = 10;

    /** @return LengthAwarePaginator<int, Transaction> */
    public function forMonth(CarbonImmutable $month, HistoryFilter $filter, string $search): LengthAwarePaginator
    {
        return Transaction::query()
            ->with('category')
            ->inMonth($month)
            ->when($filter->type(), fn (Builder $query, $type) => $query->where('type', $type))
            ->when($search !== '', function (Builder $query) use ($search): void {
                $pattern = '%'.addcslashes($search, '%_\\').'%';

                $query->where(fn (Builder $query) => $query
                    ->where('title', 'like', $pattern)
                    ->orWhereRelation('category', 'name', 'like', $pattern));
            })
            ->when($filter === HistoryFilter::Largest, fn (Builder $query) => $query->orderByDesc('amount'))
            ->orderByDesc('date')
            ->orderByDesc('id')
            ->paginate(self::PER_PAGE)
            ->withQueryString()
            ->fragment('riwayat');
    }
}
