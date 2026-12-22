<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\SaveTransactionRequest;
use App\Models\Transaction;
use Illuminate\Http\RedirectResponse;

final class TransactionController extends Controller
{
    public function store(SaveTransactionRequest $request): RedirectResponse
    {
        $transaction = Transaction::create($request->validated());

        return $this->toMonthOf($transaction, 'Transaksi tersimpan.');
    }

    public function update(SaveTransactionRequest $request, Transaction $transaction): RedirectResponse
    {
        $transaction->update($request->validated());

        return $this->toMonthOf($transaction, 'Perubahan tersimpan.');
    }

    public function destroy(Transaction $transaction): RedirectResponse
    {
        $transaction->delete();

        return $this->toMonthOf($transaction, 'Transaksi dihapus.');
    }

    private function toMonthOf(Transaction $transaction, string $status): RedirectResponse
    {
        return redirect()
            ->route('dashboard', ['month' => $transaction->date->format('Y-m')])
            ->with('status', $status);
    }
}
