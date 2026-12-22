<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Budget;
use App\Models\Category;
use App\Models\Transaction;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class DashboardTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->travelTo(CarbonImmutable::parse('2026-12-22 09:00'));
    }

    public function test_empty_dashboard_opens_without_login(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Desember 2026')
            ->assertSee('Budget belum diatur')
            ->assertSee('Belum ada transaksi di Desember 2026');
    }

    public function test_dashboard_shows_monthly_numbers(): void
    {
        $salary = Category::factory()->income()->create();
        Transaction::factory()->for($salary)->create(['amount' => 6_500_000]);
        Transaction::factory()->create(['amount' => 1_650_000]);
        Budget::create(['month' => '2026-12-01', 'amount' => 3_000_000]);

        $this->get('/')
            ->assertSee('Rp 4.850.000')
            ->assertSee('+Rp 6.500.000')
            ->assertSee('-Rp 1.650.000')
            ->assertSee('Terpakai 55%')
            ->assertSee('Sisa Rp 1.350.000');
    }

    public function test_only_the_selected_month_is_listed(): void
    {
        Transaction::factory()->create(['title' => 'Belanja November', 'date' => '2026-11-30']);
        Transaction::factory()->create(['title' => 'Belanja Desember', 'date' => '2026-12-01']);

        $this->get('/?month=2026-11')->assertSee('Belanja November')->assertDontSee('Belanja Desember');
    }

    public function test_invalid_query_falls_back_to_current_month(): void
    {
        foreach (['/?month=2027-05', '/?month=2026-13', '/?month[]=x&filter[]=x&q[]=x'] as $url) {
            $this->get($url)->assertOk()->assertSee('Desember 2026');
        }
    }

    public function test_history_filters(): void
    {
        $salary = Category::factory()->income()->create();
        Transaction::factory()->for($salary)->create(['title' => 'Gaji Pokok', 'amount' => 500]);
        Transaction::factory()->create(['title' => 'Kopi Pagi', 'amount' => 100, 'date' => '2026-12-05']);
        Transaction::factory()->create(['title' => 'Sewa Kos', 'amount' => 900, 'date' => '2026-12-02']);

        $this->get('/?filter=income')->assertSee('Gaji Pokok')->assertDontSee('Kopi Pagi');
        $this->get('/?filter=expense')->assertSee('Kopi Pagi')->assertDontSee('Gaji Pokok');
        $this->get('/')->assertSeeInOrder(['Kopi Pagi', 'Sewa Kos', 'Gaji Pokok']);
        $this->get('/?filter=largest')->assertSeeInOrder(['Sewa Kos', 'Gaji Pokok', 'Kopi Pagi']);
    }

    public function test_search_matches_title_and_category_literally(): void
    {
        $transport = Category::factory()->create(['name' => 'Transport']);
        Transaction::factory()->for($transport)->create(['title' => 'Bensin']);
        Transaction::factory()->create(['title' => 'Diskon 50%']);

        $this->get('/?q=transp')->assertSee('Edit Bensin')->assertDontSee('Edit Diskon');
        $this->get('/?q=%25')->assertSee('Edit Diskon')->assertDontSee('Edit Bensin');
    }

    public function test_history_is_paginated(): void
    {
        Transaction::factory()->for(Category::factory())->count(11)->create();

        $this->get('/')->assertSee('1 / 2');
        $this->get('/?page=2')->assertSee('2 / 2');
    }

    public function test_user_text_is_escaped(): void
    {
        Transaction::factory()->create(['title' => '<script>alert(1)</script>', 'note' => '"><b>x</b>']);

        $this->get('/')->assertDontSee('<script>alert(1)', false)->assertDontSee('"><b>x', false);
    }
}
