@use('App\Enums\SavingsStatus')
@use('App\Support\Format')
@php
    $averageDifference = $report->previousExpense > 0
        ? $report->averageDailyExpense - $report->previousAverageDailyExpense
        : null;
@endphp
<section class="summary" aria-label="Ringkasan bulan">
    <article class="card card--blue summary__card summary__card--net" data-reveal>
        <x-mascot class="summary__mascot" :pose="$report->net < 0 ? 'empty-wallet' : 'cash-rain'" />
        <div class="summary__heading">
            <h2 class="summary__label">Selisih Bulan Ini</h2>
            @if ($report->netChange !== null)
                <span @class(['badge', 'badge--lime' => $report->netChange >= 0, 'badge--yellow' => $report->netChange < 0]) title="Dibanding bulan lalu">
                    <x-icon :name="$report->netChange >= 0 ? 'trending_up' : 'trending_down'" />{{ Format::signedPercent($report->netChange) }}
                </span>
            @endif
        </div>
        <p class="summary__value" data-count-up>{{ Format::rupiah($report->net) }}</p>
        <p class="summary__note">Uang masuk {{ Format::rupiah($report->income) }}</p>
    </article>

    <article class="card summary__card" data-reveal>
        <div class="summary__heading">
            <h2 class="summary__label">Rasio Tabungan</h2>
            @if ($report->savingsStatus)
                <span @class([
                    'badge',
                    'badge--lime' => $report->savingsStatus === SavingsStatus::Healthy,
                    'badge--yellow' => $report->savingsStatus === SavingsStatus::Warning,
                    'badge--danger' => $report->savingsStatus === SavingsStatus::Deficit,
                ])>{{ $report->savingsStatus->label() }}</span>
            @endif
        </div>
        <p class="summary__value" data-count-up>{{ $report->savingsRate === null ? '-' : Format::percent($report->savingsRate) }}</p>
        <p class="summary__note">{{ $report->savingsRate === null ? 'Belum ada uang masuk bulan ini' : 'Target ideal minimal 20% per bulan' }}</p>
    </article>

    <article class="card card--white summary__card" data-reveal>
        <div class="summary__heading">
            <h2 class="summary__label">Rata-rata Pengeluaran/Hari</h2>
            <span class="badge badge--yellow">{{ $report->countedDays }} HARI</span>
        </div>
        <p class="summary__value" data-count-up>{{ Format::rupiah($report->averageDailyExpense ?? 0) }}</p>
        <p class="summary__note">
            @if ($averageDifference === null)
                Belum ada pengeluaran bulan lalu untuk dibandingkan
            @elseif ($averageDifference === 0)
                Sama dengan bulan lalu
            @else
                {{ $averageDifference < 0 ? 'Turun' : 'Naik' }} {{ Format::rupiah(abs($averageDifference)) }}/hari dibanding bulan lalu
            @endif
        </p>
    </article>
</section>
