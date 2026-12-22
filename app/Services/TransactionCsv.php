<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Transaction;
use Carbon\CarbonImmutable;

final class TransactionCsv
{
    private const HEADER = ['Tanggal', 'Jenis', 'Nama', 'Kategori', 'Nominal', 'Catatan'];

    /** @param resource $stream */
    public function write($stream, CarbonImmutable $month): void
    {
        // BOM membuat Excel membaca file sebagai UTF-8.
        fwrite($stream, "\u{FEFF}");
        $this->writeRow($stream, self::HEADER);

        $transactions = Transaction::query()
            ->with('category')
            ->inMonth($month)
            ->orderBy('date')
            ->orderBy('id')
            ->get();

        foreach ($transactions as $transaction) {
            $this->writeRow($stream, [
                $transaction->date->toDateString(),
                $transaction->type->label(),
                self::escapeFormula($transaction->title),
                self::escapeFormula($transaction->category->name),
                $transaction->amount,
                self::escapeFormula($transaction->note ?? ''),
            ]);
        }
    }

    /**
     * @param  resource  $stream
     * @param  list<string|int>  $row
     */
    private function writeRow($stream, array $row): void
    {
        fputcsv($stream, $row, escape: '');
    }

    /** Mencegah Excel menjalankan teks yang diawali karakter rumus. */
    private static function escapeFormula(string $text): string
    {
        return preg_match('/^[=+\-@\t\r]/', $text) === 1 ? "'".$text : $text;
    }
}
