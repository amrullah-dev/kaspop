@use('App\Support\Format')
@php
    $previousMonth = $report->month->subMonth();
    $difference = $report->expense - $report->previousExpense;
    [$title, $pose, $status] = match (true) {
        $report->expenseChange === null => ['Belum ada pembanding', 'thinking', 'BELUM ADA DATA'],
        $difference < 0 => ['Lebih Hemat '.Format::percent(abs($report->expenseChange)), 'smug', 'HEMAT'],
        $difference > 0 => ['Lebih Boros '.Format::percent($report->expenseChange), 'receipt', 'LEBIH BOROS'],
        default => ['Sama dengan bulan lalu', 'peace', 'STABIL'],
    };
@endphp
<article class="window" data-reveal>
    <header class="window__bar">
        <span class="window__title">STATUS_HEMAT.EXE</span>
    </header>
    <div class="window__body comparison">
        <div>
            <div class="comparison__heading">
                <h2 class="heading">{{ $title }}</h2>
                @if ($report->expenseChange !== null && $difference !== 0)
                    <span @class(['badge', 'badge--lime' => $difference < 0, 'badge--yellow' => $difference > 0])>
                        <x-icon :name="$difference < 0 ? 'trending_down' : 'trending_up'" />{{ $difference > 0 ? '+' : '' }}{{ Format::rupiah($difference) }}
                    </span>
                @endif
            </div>
            <p class="text-muted">
                @if ($report->expenseChange === null)
                    Tidak ada pengeluaran tercatat di {{ $previousMonth->translatedFormat('F Y') }}.
                @elseif ($report->isInProgress())
                    {{ $selection->label() }} belum selesai, jadi angka ini masih bisa berubah.
                @else
                    Pengeluaran {{ $selection->label() }} dibanding {{ $previousMonth->translatedFormat('F Y') }}.
                @endif
            </p>
        </div>

        <dl class="comparison__totals">
            <div>
                <dt>Bulan Ini ({{ $report->month->translatedFormat('M Y') }})</dt>
                <dd class="comparison__current">{{ Format::rupiah($report->expense) }}</dd>
            </div>
            <div>
                <dt>Bulan Lalu ({{ $previousMonth->translatedFormat('M Y') }})</dt>
                <dd>{{ Format::rupiah($report->previousExpense) }}</dd>
            </div>
        </dl>

        <div class="meter">
            <div class="meter__mood"><x-mascot :pose="$pose" /></div>
            <div class="meter__progress">
                <div class="meter__scale meter__scale--top">
                    <span>RASIO VS BULAN LALU</span>
                    <span>{{ $report->expenseRatio === null ? '-' : Format::percent($report->expenseRatio) }}</span>
                </div>
                <x-segments label="Pengeluaran dibanding bulan lalu" :ratio="$report->expenseRatio ?? 0.0" />
                <div class="meter__scale"><span>STATUS: {{ $status }}</span></div>
            </div>
        </div>
    </div>
</article>
