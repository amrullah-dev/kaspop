<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class SaveBudgetRequest extends FormRequest
{
    use NormalizesAmount;

    protected $errorBag = 'budget';

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'month' => ['bail', 'required', 'date_format:Y-m', 'after_or_equal:2000-01', 'before_or_equal:today'],
            'amount' => $this->amountRules(),
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            ...$this->amountMessages(),
            'month' => 'Bulan budget tidak valid.',
        ];
    }
}
