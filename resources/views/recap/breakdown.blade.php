@use('App\Support\Format')
<article class="card breakdown" data-reveal>
    <header class="breakdown__header">
        <div>
            <h2 class="heading">Rincian Pengeluaran per Kategori</h2>
            <p class="text-small">Distribusi total pengeluaran {{ $selection->label() }}</p>
        </div>
        <span class="badge badge--white">{{ count($report->categories) }} Kategori</span>
    </header>

    @if ($report->categories === [])
        <div class="empty">
            <x-mascot class="empty__mascot" pose="sitting" />
            <p class="empty__title">Belum ada pengeluaran di {{ $selection->label() }}</p>
        </div>
    @else
        <div class="breakdown__body">
            <div class="donut">
                {{-- Angkanya sudah ada di daftar kategori, jadi grafik ini hanya visual. --}}
                <svg viewBox="0 0 280 280" aria-hidden="true">
                    @foreach ($donutPaths as $path)
                        <path class="donut__slice" d="{{ $path }}" />
                    @endforeach
                </svg>
                <p class="donut__label">
                    <span class="text-small">Total Keluar</span>
                    <strong class="mono">{{ Format::rupiah($report->expense) }}</strong>
                </p>
            </div>

            <ul class="categories__list breakdown__list">
                @foreach ($report->categories as $category)
                    <li class="categories__item">
                        <i class="breakdown__swatch" aria-hidden="true"></i>
                        <span class="categories__name">{{ $category->name }}</span>
                        <span class="mono">{{ Format::rupiah($category->amount) }}</span>
                        <span class="badge">{{ round($category->share * 100) }}%</span>
                    </li>
                @endforeach
            </ul>
        </div>
    @endif
</article>
