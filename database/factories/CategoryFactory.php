<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\TransactionType;
use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Category> */
final class CategoryFactory extends Factory
{
    public function definition(): array
    {
        return [
            'type' => TransactionType::Expense,
            'name' => fake()->unique()->lexify('Kategori ??????'),
            'icon' => 'category',
        ];
    }

    public function income(): self
    {
        return $this->state(['type' => TransactionType::Income]);
    }
}
