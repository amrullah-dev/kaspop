<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\TransactionType;
use App\Models\Category;
use Illuminate\Database\Seeder;

final class CategorySeeder extends Seeder
{
    /** Nama ikon mengikuti Material Symbols, sama seperti di desain. */
    private const DEFAULTS = [
        'income' => [
            'Gaji' => 'payments',
            'Freelance' => 'design_services',
            'Lainnya' => 'category',
        ],
        'expense' => [
            'Makan & Kopi' => 'local_cafe',
            'Transport' => 'directions_car',
            'Belanja' => 'shopping_bag',
            'Hiburan' => 'stadia_controller',
            'Tagihan' => 'receipt_long',
            'Lainnya' => 'category',
        ],
    ];

    public function run(): void
    {
        foreach (self::DEFAULTS as $type => $categories) {
            foreach ($categories as $name => $icon) {
                Category::firstOrCreate(
                    ['type' => TransactionType::from($type), 'name' => $name],
                    ['icon' => $icon],
                );
            }
        }
    }
}
