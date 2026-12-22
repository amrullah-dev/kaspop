<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\TransactionType;
use App\Models\Category;
use App\Models\Transaction;
use App\Support\Icons;
use Carbon\CarbonImmutable;
use Database\Seeders\CategorySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class CategorySettingsTest extends TestCase
{
    use RefreshDatabase;

    private Category $food;

    private Category $transport;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->travelTo(CarbonImmutable::parse('2026-12-22 09:00'));
        $this->food = Category::factory()->create(['name' => 'Makan']);
        $this->transport = Category::factory()->create(['name' => 'Transport']);
    }

    public function test_settings_lists_active_and_archived_categories(): void
    {
        $this->get('/settings')->assertOk()->assertSee('Makan')->assertDontSee('Arsip</h2>', false);

        $this->food->update(['archived_at' => now()]);

        $this->get('/settings')->assertSee('Arsip</h2>', false)->assertSee('Pulihkan Makan');
    }

    public function test_category_can_be_created(): void
    {
        $this->post('/categories', ['type' => 'income', 'name' => 'Dividen', 'icon' => 'savings'])
            ->assertRedirect('/settings')->assertSessionHas('status');

        $this->assertDatabaseHas('categories', ['type' => 'income', 'name' => 'Dividen', 'icon' => 'savings']);
    }

    public function test_invalid_category_is_rejected(): void
    {
        $valid = ['type' => 'expense', 'name' => 'Baru', 'icon' => 'savings'];

        foreach ([['name' => 'makan', 'name'], ['name' => ' ', 'name'], ['icon' => 'skull', 'icon'], ['type' => 'x', 'type']] as $case) {
            $field = array_pop($case);
            $this->post('/categories', [...$valid, ...$case])->assertSessionHasErrors($field, null, 'category');
        }

        $this->assertDatabaseCount('categories', 2);
    }

    public function test_same_name_is_allowed_for_other_type(): void
    {
        $this->post('/categories', ['type' => 'income', 'name' => 'Makan', 'icon' => 'category'])->assertSessionHasNoErrors();
    }

    public function test_update_keeps_type(): void
    {
        $this->put("/categories/{$this->food->id}", ['type' => 'income', 'name' => 'Makan', 'icon' => 'restaurant'])
            ->assertSessionHasNoErrors();

        $this->food->refresh();
        $this->assertSame('restaurant', $this->food->icon);
        $this->assertSame(TransactionType::Expense, $this->food->type);
    }

    public function test_unused_category_is_deleted(): void
    {
        $this->delete("/categories/{$this->food->id}")->assertRedirect('/settings');

        $this->assertModelMissing($this->food);
    }

    public function test_used_category_is_archived_and_can_be_restored(): void
    {
        Transaction::factory()->for($this->food)->create();

        $this->delete("/categories/{$this->food->id}");
        $this->assertNotNull($this->food->refresh()->archived_at);

        $this->put("/categories/{$this->food->id}/restore");
        $this->assertNull($this->food->refresh()->archived_at);
    }

    public function test_last_active_category_of_a_type_is_kept(): void
    {
        $this->transport->update(['archived_at' => now()]);

        $this->delete("/categories/{$this->food->id}")->assertSessionHas('error', 'Sisakan minimal satu kategori Uang Keluar.');

        $this->assertNull($this->food->refresh()->archived_at);
    }

    public function test_old_transaction_can_keep_its_archived_category(): void
    {
        $transaction = Transaction::factory()->for($this->food)->create();
        $other = Transaction::factory()->for($this->transport)->create();
        $this->food->update(['archived_at' => now()]);
        $payload = ['type' => 'expense', 'title' => 'Baru', 'amount' => '500', 'category_id' => $this->food->id, 'date' => '2026-12-01'];

        $this->put("/transactions/{$transaction->id}", $payload)->assertSessionHasNoErrors();
        $this->put("/transactions/{$other->id}", $payload)->assertSessionHasErrors('category_id', null, 'transaction');
        $this->assertSame('Baru', $transaction->refresh()->title);
    }

    public function test_default_categories_use_available_icons(): void
    {
        $this->seed(CategorySeeder::class);

        $this->assertSame([], array_diff(Category::pluck('icon')->all(), array_keys(Icons::CATEGORY)));
    }
}
