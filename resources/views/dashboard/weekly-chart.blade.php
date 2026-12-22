@use('App\Support\Format')
<article class="card chart" data-reveal>
    <header class="chart__header">
        <div>
            <h2 class="heading">Arus Kas Mingguan</h2>
            <p class="text-small">Perbandingan mingguan {{ $selection->label() }}</p>
        </div>
        <div class="chart__legend">
            <span><i class="swatch swatch--income" aria-hidden="true"></i>Uang Masuk</span>
            <span><i class="swatch swatch--expense" aria-hidden="true"></i>Uang Keluar</span>
        </div>
    </header>

    @if ($report->income === 0 && $report->expense === 0)
        <div class="empty">
            <x-mascot class="empty__mascot" pose="sitting" />
            <p class="empty__title">Belum ada arus kas bulan ini</p>
            <p class="text-muted">Grafiknya muncul setelah kamu mencatat transaksi.</p>
        </div>
    @else
        <div class="chart__body">
            <div class="chart__ticks" aria-hidden="true">
                @foreach ($scale->ticks() as $tick)
                    <span>{{ Format::compactRupiah($tick) }}</span>
                @endforeach
            </div>
            <div class="chart__plot">
                @foreach ($report->weeks as $week)
                    <div class="chart__week">
                        @foreach (['income' => 'Uang Masuk', 'expense' => 'Uang Keluar'] as $type => $label)
                            {{-- SVG dipakai supaya tinggi batang tidak perlu inline style. --}}
                            <svg class="bar bar--{{ $type }}" role="img" aria-label="Minggu {{ $week->week }}, {{ $label }}: {{ Format::rupiah($week->$type) }}">
                                <title>Minggu {{ $week->week }}, {{ $label }}: {{ Format::rupiah($week->$type) }}</title>
                                @if ($week->$type > 0)
                                    <rect y="{{ 100 - $scale->percentOf($week->$type) }}%" height="110%" rx="6" />
                                @endif
                            </svg>
                        @endforeach
                    </div>
                @endforeach
            </div>
            <div class="chart__labels" aria-hidden="true">
                @foreach ($report->weeks as $week)
                    <span><span class="chart__label-long">Minggu </span><span class="chart__label-short">M</span>{{ $week->week }}</span>
                @endforeach
            </div>
        </div>
    @endif
</article>
