<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Models\Transaction;
use App\Support\Format;

trait NormalizesAmount
{
    /** Form mengirim nominal dengan titik ribuan, misalnya 1.500.000. */
    protected function prepareForValidation(): void
    {
        $amount = $this->input('amount');

        if (is_string($amount) && preg_match('/^\d{1,3}(\.\d{3})+$/', $amount) === 1) {
            $this->merge(['amount' => str_replace('.', '', $amount)]);
        }
    }

    /** @return list<string> */
    protected function amountRules(): array
    {
        return ['bail', 'required', 'integer', 'min:1', 'max:'.Transaction::MAX_AMOUNT];
    }

    /** @return array<string, string> */
    protected function amountMessages(): array
    {
        return [
            'amount.required' => 'Isi nominalnya dulu.',
            'amount.integer' => 'Nominal harus berupa angka tanpa desimal.',
            'amount.min' => 'Nominal minimal Rp 1.',
            'amount.max' => 'Nominal maksimal '.Format::rupiah(Transaction::MAX_AMOUNT).'.',
        ];
    }
}
