<form class="search" role="search" action="{{ route('dashboard') }}#riwayat">
    <input type="hidden" name="month" value="{{ $selection->key() }}">
    <input type="hidden" name="filter" value="{{ $filter->value }}">
    <label class="sr-only" for="search">Cari transaksi atau kategori</label>
    <input class="search__input" id="search" type="search" name="q" value="{{ $search }}" maxlength="80" placeholder="Cari transaksi atau kategori...">
    <button class="search__button" type="submit" aria-label="Cari transaksi"><x-icon name="search" /></button>
</form>
