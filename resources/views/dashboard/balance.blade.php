@use('App\Support\Format')
<article class="card card--blue balance" data-reveal>
    @if ($report->net < 0)
        <x-mascot class="balance__mascot sticker" pose="empty-wallet" data-mascot-idle alt="Maskot KasPop melihat dompet kosong" />
    @else
        <x-mascot class="balance__mascot sticker" pose="coin" data-mascot-idle data-mascot-coins alt="Maskot KasPop memegang koin emas" />
    @endif

    <div class="balance__main">
        <div class="balance__heading">
            <h1 class="balance__label">Selisih Bulan Ini</h1>
            @if ($report->netChange !== null)
                <span @class(['badge', 'badge--lime' => $report->netChange >= 0, 'badge--yellow' => $report->netChange < 0]) title="Dibanding bulan lalu">
                    <x-icon :name="$report->netChange >= 0 ? 'trending_up' : 'trending_down'" />
                    {{ Format::signedPercent($report->netChange) }}
                </span>
            @endif
        </div>
        <p class="balance__amount" data-count-up>{{ Format::rupiah($report->net) }}</p>
    </div>

    <div class="balance__flows">
        <span class="flow">
            <i class="dot dot--lime" aria-hidden="true"></i>
            Uang Masuk: {{ $report->income > 0 ? '+' : '' }}{{ Format::rupiah($report->income) }}
        </span>
        <span class="flow flow--yellow">
            <i class="dot dot--blue" aria-hidden="true"></i>
            Uang Keluar: {{ Format::rupiah(-$report->expense) }}
        </span>
    </div>
</article>
