<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Category;
use App\Models\Transaction;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Transaction> */
final class TransactionFactory extends Factory
{
    public function definition(): array
    {
        return [
            'category_id' => Category::factory(),
            'type' => fn (array $attributes) => Category::findOrFail($attributes['category_id'])->type,
            'title' => 'Transaksi contoh',
            'amount' => fake()->numberBetween(1_000, 1_000_000),
            'date' => '2026-12-01',
        ];
    }
}
