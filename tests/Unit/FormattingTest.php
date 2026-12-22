<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Services\Reports\ChartScale;
use App\Services\Reports\WeekTotal;
use App\Support\Format;
use App\Support\Segments;
use PHPUnit\Framework\TestCase;

final class FormattingTest extends TestCase
{
    public function test_rupiah_and_percent(): void
    {
        $this->assertSame('Rp 4.850.000', Format::rupiah(4_850_000));
        $this->assertSame('-Rp 50.000', Format::rupiah(-50_000));
        $this->assertSame('Rp 0', Format::rupiah(0));
        $this->assertSame(['500rb', '2,5jt', '100', '1M'], array_map(Format::compactRupiah(...), [500_000, 2_500_000, 100, 1_000_000_000]));
        $this->assertSame('100%', Format::percent(1.0));
        $this->assertSame('+12,4%', Format::signedPercent(0.124));
        $this->assertSame('-21,4%', Format::signedPercent(-0.2142));
    }

    public function test_chart_scale_covers_largest_value(): void
    {
        $scale = ChartScale::forWeeks([new WeekTotal(1, 5_500_000, 420_000)]);

        $this->assertSame([6_000_000, 4_000_000, 2_000_000, 0], $scale->ticks());
        $this->assertSame(91.67, $scale->percentOf(5_500_000));
        $this->assertSame([3, 2, 1, 0], ChartScale::forWeeks([new WeekTotal(1, 0, 0)])->ticks());
    }

    public function test_filled_segments(): void
    {
        $this->assertSame([0, 1, 6, 7, 10, 10], array_map(Segments::filled(...), [0.0, 0.001, 0.55, 0.7, 1.0, 2.0]));
    }
}
