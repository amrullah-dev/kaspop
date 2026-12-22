@use('App\Support\Format')
@php
    $budget = $report->budget;
    $pose = match ($budget?->status) {
        App\Enums\BudgetStatus::Exceeded => 'receipt',
        App\Enums\BudgetStatus::Warning => 'worried',
        App\Enums\BudgetStatus::Safe => 'happy',
        null => 'thinking',
    };
@endphp
<article class="window budget" data-reveal>
    <header class="window__bar">
        <span class="window__title">BUDGET_BULANAN.EXE</span>
        <button class="window__action" type="button" data-dialog-open="budget-dialog">{{ $budget ? 'Ubah' : 'Atur' }}</button>
    </header>
    <div class="window__body budget__body">
        @if ($budget)
            <div>
                <div class="budget__heading">
                    <h2 class="heading">Terpakai {{ Format::percent($budget->usage) }}</h2>
                    @if ($budget->remaining >= 0)
                        <span class="budget__remaining">Sisa {{ Format::rupiah($budget->remaining) }}</span>
                    @else
                        <span class="budget__remaining budget__remaining--over">Lewat {{ Format::rupiah(-$budget->remaining) }}</span>
                    @endif
                </div>
                <p class="text-muted">{{ Format::rupiah($budget->spent) }} dari <strong class="mono">{{ Format::rupiah($budget->amount) }}</strong></p>
            </div>
        @else
            <div>
                <h2 class="heading">Budget belum diatur</h2>
                <p class="text-muted">Tentukan batas pengeluaran supaya kamu tahu kapan harus ngerem.</p>
            </div>
        @endif

        <div class="meter">
            <div class="meter__mood"><x-mascot :pose="$pose" /></div>
            @if ($budget)
                <div class="meter__progress">
                    <x-segments label="Budget terpakai" :ratio="$budget->usage" />
                    <div class="meter__scale">
                        <span>0%</span>
                        <span>{{ $budget->status === App\Enums\BudgetStatus::Safe ? 'AMAN < 80%' : Str::upper($budget->status->label()) }}</span>
                        <span>100%</span>
                    </div>
                </div>
            @else
                <button class="button button--blue" type="button" data-dialog-open="budget-dialog">Atur Budget</button>
            @endif
        </div>
    </div>
</article>
