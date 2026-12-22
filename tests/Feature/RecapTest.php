<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Transaction;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class RecapTest extends TestCase
{
    use RefreshDatabase;

    private Category $salary;

    private Category $food;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->travelTo(CarbonImmutable::parse('2027-01-10 09:00'));
        $this->salary = Category::factory()->income()->create(['name' => 'Gaji']);
        $this->food = Category::factory()->create(['name' => 'Makan & Kopi']);
    }

    public function test_empty_recap_opens(): void
    {
        $this->get('/recap')
            ->assertOk()
            ->assertSee('Januari 2027')
            ->assertSee('Belum ada pembanding')
            ->assertSee('Belum ada uang masuk bulan ini')
            ->assertSee('Belum ada pengeluaran di Januari 2027');
    }

    public function test_finished_month_is_compared_with_previous_month(): void
    {
        $this->record($this->food, 2_100_000, '2026-11-10');
        $this->record($this->food, 1_650_000, '2026-12-10');
        $this->record($this->salary, 6_500_000, '2026-12-01');

        $this->get('/recap?month=2026-12')
            ->assertSee('Rp 4.850.000')
            ->assertSee('74,6%')
            ->assertSee('SEHAT')
            ->assertSee('31 HARI')
            ->assertSee('Turun Rp 16.774/hari')
            ->assertSee('Lebih Hemat 21,4%')
            ->assertSee('-Rp 450.000')
            ->assertSee('78,6%')
            ->assertDontSee('belum selesai');
    }

    public function test_higher_spending_and_running_month_are_labelled(): void
    {
        $this->record($this->food, 100_000, '2026-12-10');
        $this->record($this->food, 150_000, '2027-01-05');

        $this->get('/recap')
            ->assertSee('Lebih Boros 50%')
            ->assertSee('+Rp 50.000')
            ->assertSee('10 HARI')
            ->assertSee('Januari 2027 belum selesai');
    }

    public function test_csv_contains_only_the_selected_month(): void
    {
        $this->record($this->salary, 6_500_000, '2026-12-01', 'Gaji, Desember');
        $this->record($this->food, 25_000, '2026-12-31', 'Kopi "susu"', 'enak');
        $this->record($this->food, 1, '2027-01-01', 'Tahun baru');

        $response = $this->get('/recap/download?month=2026-12')->assertOk()->assertDownload('kaspop-2026-12.csv');

        $this->assertSame(
            "\u{FEFF}Tanggal,Jenis,Nama,Kategori,Nominal,Catatan\n"
            ."2026-12-01,\"Uang Masuk\",\"Gaji, Desember\",Gaji,6500000,\n"
            ."2026-12-31,\"Uang Keluar\",\"Kopi \"\"susu\"\"\",\"Makan & Kopi\",25000,enak\n",
            $response->streamedContent(),
        );
    }

    public function test_csv_neutralizes_spreadsheet_formulas(): void
    {
        $this->record($this->food, 1_000, '2027-01-05', '=HYPERLINK("x")', '+1');

        $csv = $this->get('/recap/download')->streamedContent();

        $this->assertStringContainsString("\"'=HYPERLINK(\"\"x\"\")\"", $csv);
        $this->assertStringContainsString(",'+1", $csv);
    }

    private function record(Category $category, int $amount, string $date, string $title = 'Contoh', ?string $note = null): void
    {
        Transaction::factory()->for($category)->create([
            'type' => $category->type,
            'title' => $title,
            'amount' => $amount,
            'date' => $date,
            'note' => $note,
        ]);
    }
}
