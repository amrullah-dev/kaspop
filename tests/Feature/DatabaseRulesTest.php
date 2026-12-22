<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\TransactionType;
use App\Models\Budget;
use App\Models\Category;
use App\Models\Transaction;
use Database\Seeders\CategorySeeder;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class DatabaseRulesTest extends TestCase
{
    use RefreshDatabase;

    public function test_default_categories_can_be_seeded_repeatedly(): void
    {
        $this->seed(CategorySeeder::class);
        $this->seed(CategorySeeder::class);

        $this->assertSame(3, Category::where('type', TransactionType::Income)->count());
        $this->assertSame(6, Category::where('type', TransactionType::Expense)->count());
    }

    public function test_transaction_type_must_match_its_category(): void
    {
        $category = Category::factory()->income()->create();

        $this->expectException(QueryException::class);
        $this->expectExceptionMessage('foreign key constraint fails');
        Transaction::factory()->for($category)->create(['type' => TransactionType::Expense]);
    }

    public function test_used_category_cannot_be_deleted(): void
    {
        $transaction = Transaction::factory()->create();

        $this->expectException(QueryException::class);
        $this->expectExceptionMessage('foreign key constraint fails');
        $transaction->category->delete();
    }

    public function test_zero_amount_is_rejected(): void
    {
        $this->expectException(QueryException::class);
        $this->expectExceptionMessage('transactions_amount_check');
        Transaction::factory()->create(['amount' => 0]);
    }

    public function test_amount_above_limit_is_rejected(): void
    {
        $this->expectException(QueryException::class);
        $this->expectExceptionMessage('transactions_amount_check');
        Transaction::factory()->create(['amount' => Transaction::MAX_AMOUNT + 1]);
    }

    public function test_budget_month_must_be_the_first_day(): void
    {
        $this->expectException(QueryException::class);
        $this->expectExceptionMessage('budgets_month_check');
        Budget::create(['month' => '2026-12-02', 'amount' => 1_000]);
    }
}
