@use('App\Support\Format')
<article class="card categories" data-reveal>
    <header class="card__header">
        <h2 class="heading">Kategori Teratas</h2>
        <span class="avatar avatar--yellow"><x-mascot pose="peace" /></span>
    </header>

    @if ($report->categories === [])
        <div class="empty">
            <p class="empty__title">Belum ada pengeluaran</p>
            <p class="text-muted">Kategori dengan pengeluaran terbesar tampil di sini.</p>
        </div>
    @else
        <ul class="categories__list">
            @foreach (array_slice($report->categories, 0, 4) as $category)
                <li class="categories__item">
                    <span class="tile"><x-icon :name="$category->icon" /></span>
                    <span class="categories__name">{{ $category->name }}</span>
                    <span class="mono">{{ Format::rupiah($category->amount) }}</span>
                    <span class="badge">{{ round($category->share * 100) }}%</span>
                </li>
            @endforeach
        </ul>
    @endif
</article>
