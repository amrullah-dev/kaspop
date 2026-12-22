<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Enums\TransactionType;
use App\Models\Category;
use App\Models\Transaction;
use Illuminate\Contracts\Database\Query\Builder;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class SaveTransactionRequest extends FormRequest
{
    use NormalizesAmount;

    protected $errorBag = 'transaction';

    /** @return array<string, mixed> */
    public function rules(): array
    {
        $type = $this->input('type');
        $transaction = $this->route('transaction');
        $currentCategoryId = $transaction instanceof Transaction ? $transaction->category_id : null;

        return [
            'type' => ['bail', 'required', 'string', Rule::enum(TransactionType::class)],
            'title' => ['bail', 'required', 'string', 'max:80'],
            'amount' => $this->amountRules(),
            'category_id' => [
                'bail',
                'required',
                'integer',
                Rule::exists(Category::class, 'id')
                    ->where('type', is_string($type) ? $type : '')
                    // Transaksi lama boleh tetap memakai kategorinya yang sudah diarsipkan.
                    ->where(fn (Builder $query) => $query
                        ->whereNull('archived_at')
                        ->orWhere('id', $currentCategoryId)),
            ],
            'date' => ['bail', 'required', 'date_format:Y-m-d', 'after_or_equal:2000-01-01', 'before_or_equal:today'],
            'note' => ['bail', 'nullable', 'string', 'max:200'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            ...$this->amountMessages(),
            'type' => 'Pilih Uang Masuk atau Uang Keluar.',
            'title.required' => 'Isi nama transaksinya dulu.',
            'title.max' => 'Nama transaksi maksimal 80 karakter.',
            'category_id.required' => 'Pilih kategorinya dulu.',
            'category_id' => 'Kategori ini tidak cocok dengan jenis transaksinya.',
            'date.before_or_equal' => 'Tanggal tidak boleh di masa depan.',
            'date' => 'Isi tanggal yang valid.',
            'note.max' => 'Catatan maksimal 200 karakter.',
        ];
    }
}
