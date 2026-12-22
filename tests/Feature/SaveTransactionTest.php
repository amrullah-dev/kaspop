<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Budget;
use App\Models\Category;
use App\Models\Transaction;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

final class SaveTransactionTest extends TestCase
{
    use RefreshDatabase;

    private Category $food;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->travelTo(CarbonImmutable::parse('2026-12-22 09:00'));
        $this->food = Category::factory()->create();
    }

    public function test_transaction_is_stored_and_its_month_is_opened(): void
    {
        $this->post('/transactions', $this->payload(['date' => '2026-11-30']))
            ->assertRedirect('/?month=2026-11')
            ->assertSessionHas('status');

        $this->assertDatabaseHas('transactions', [
            'title' => 'Kopi susu',
            'amount' => 1_500_000,
            'type' => 'expense',
            'date' => '2026-11-30',
        ]);
    }

    /** @param array<string, mixed> $override */
    #[DataProvider('invalidPayloads')]
    public function test_invalid_input_is_rejected(array $override, string $field): void
    {
        $this->post('/transactions', $this->payload($override))->assertSessionHasErrors($field, null, 'transaction');

        $this->assertDatabaseCount('transactions', 0);
    }

    /** @return array<string, array{array<string, mixed>, string}> */
    public static function invalidPayloads(): array
    {
        return [
            'zero amount' => [['amount' => '0'], 'amount'],
            'negative amount' => [['amount' => '-5'], 'amount'],
            'decimal amount' => [['amount' => '1.5'], 'amount'],
            'amount above limit' => [['amount' => '1.000.000.000.000'], 'amount'],
            'future date' => [['date' => '2026-12-23'], 'date'],
            'blank title' => [['title' => '  '], 'title'],
            'unknown type' => [['type' => 'transfer'], 'type'],
            'array type' => [['type' => ['expense']], 'type'],
            'category of other type' => [['type' => 'income'], 'category_id'],
            'unknown category' => [['category_id' => 999_999], 'category_id'],
        ];
    }

    public function test_archived_category_is_rejected(): void
    {
        $this->food->update(['archived_at' => now()]);

        $this->post('/transactions', $this->payload())->assertSessionHasErrors('category_id', null, 'transaction');
    }

    public function test_failed_form_reopens_with_old_input(): void
    {
        $transaction = Transaction::factory()->for($this->food)->create();

        $this->from('/')->followingRedirects()
            ->put("/transactions/{$transaction->id}", $this->payload(['amount' => '0', 'transaction_id' => $transaction->id]))
            ->assertSee('data-open-on-load', false)
            ->assertSee('Nominal minimal Rp 1.')
            ->assertSee('value="Kopi susu"', false)
            ->assertSee('action="'.route('transactions.update', $transaction).'"', false);
    }

    public function test_transaction_can_be_updated(): void
    {
        $transaction = Transaction::factory()->for($this->food)->create();

        $this->put("/transactions/{$transaction->id}", $this->payload())->assertRedirect('/?month=2026-12');

        $this->assertSame('Kopi susu', $transaction->refresh()->title);
        $this->assertSame(1_500_000, $transaction->amount);
    }

    public function test_transaction_can_be_deleted(): void
    {
        $transaction = Transaction::factory()->for($this->food)->create();

        $this->delete("/transactions/{$transaction->id}")->assertRedirect('/?month=2026-12');

        $this->assertModelMissing($transaction);
    }

    public function test_budget_is_created_then_replaced(): void
    {
        $this->put('/budget', ['month' => '2026-12', 'amount' => '3.000.000'])->assertRedirect('/?month=2026-12');
        $this->put('/budget', ['month' => '2026-12', 'amount' => '4.000.000'])->assertRedirect('/?month=2026-12');

        $this->assertSame([4_000_000], Budget::pluck('amount')->all());
    }

    public function test_invalid_budget_is_rejected(): void
    {
        $this->put('/budget', ['month' => '2027-01', 'amount' => '0'])
            ->assertSessionHasErrors(['month', 'amount'], null, 'budget');

        $this->assertDatabaseCount('budgets', 0);
    }

    /**
     * @param  array<string, mixed>  $override
     * @return array<string, mixed>
     */
    private function payload(array $override = []): array
    {
        return [
            'type' => 'expense',
            'title' => 'Kopi susu',
            'amount' => '1.500.000',
            'category_id' => $this->food->id,
            'date' => '2026-12-22',
            'note' => '',
            ...$override,
        ];
    }
}
