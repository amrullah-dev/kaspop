@props(['page', 'selection' => null])
<header class="topbar">
    <a class="brand" href="{{ route('dashboard') }}">
        <span class="brand__dots" aria-hidden="true"><i></i><i></i><i></i></span>
        KasPop
    </a>

    <nav class="site-nav" aria-label="Halaman">
        @foreach (['dashboard' => 'Dashboard', 'recap' => 'Rekap', 'settings' => 'Pengaturan'] as $route => $label)
            <a @class(['site-nav__link', 'site-nav__link--active' => $route === $page]) @if ($route === $page) aria-current="page" @endif
                href="{{ route($route, $selection && $route !== 'settings' ? ['month' => $selection->key()] : []) }}">{{ $label }}</a>
        @endforeach
    </nav>

    {{ $slot }}

    @if ($selection)
    <nav class="month" aria-label="Pilih bulan">
        <a class="month__link" href="{{ route($page, ['month' => $selection->previousKey()]) }}" aria-label="Bulan sebelumnya"><x-icon name="chevron_left" /></a>
        <span class="month__label">{{ $selection->label() }}</span>
        @if ($selection->nextKey())
            <a class="month__link" href="{{ route($page, ['month' => $selection->nextKey()]) }}" aria-label="Bulan berikutnya"><x-icon name="chevron_right" /></a>
        @else
            <span class="month__link month__link--disabled"><x-icon name="chevron_right" /></span>
        @endif
    </nav>
    @endif

    {{ $action ?? '' }}
</header>
