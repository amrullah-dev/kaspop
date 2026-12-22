@use('App\Enums\TransactionType')
@extends('layouts.app')

@section('title', 'Pengaturan')

@section('content')
    <x-topbar page="settings" />

    <h1 class="sr-only">Pengaturan</h1>

    <section class="bento bento--even" aria-label="Kategori aktif">
        @foreach ([TransactionType::Expense, TransactionType::Income] as $type)
            <article class="card settings-card" data-reveal>
                <header class="card__header">
                    <h2 class="heading">Kategori {{ $type->label() }}</h2>
                    <button class="button button--yellow" type="button"
                        data-category-create
                        data-url="{{ route('categories.store') }}"
                        data-type="{{ $type->value }}"
                        data-heading="Kategori {{ $type->label() }} baru">+ Tambah</button>
                </header>
                <ul class="categories__list">
                    @foreach ($activeByType->get($type->value, []) as $category)
                        @include('settings.category-item')
                    @endforeach
                </ul>
            </article>
        @endforeach
    </section>

    @if ($archived->isNotEmpty())
        <section class="card settings-card" aria-labelledby="archive-title" data-reveal>
            <div>
                <h2 class="heading" id="archive-title">Arsip</h2>
                <p class="text-muted">Tidak muncul saat mencatat transaksi baru, tetapi tetap ada di riwayat dan rekap.</p>
            </div>
            <ul class="categories__list settings-archive">
                @foreach ($archived as $category)
                    @include('settings.category-item')
                @endforeach
            </ul>
        </section>
    @endif

    <section class="card" aria-label="Tampilan" data-reveal>
        <label class="switch">
            <span>
                <span class="heading">Animasi</span>
                <span class="switch__hint">Gerakan kartu, grafik, angka, dan maskot. Pilihan ini disimpan di browser ini.</span>
            </span>
            <input class="sr-only" id="motion-toggle" type="checkbox" role="switch" autocomplete="off" checked>
            <span class="switch__track" aria-hidden="true"></span>
        </label>
    </section>

    @include('settings.category-dialog')
    <x-delete-dialog title="HAPUS_KATEGORI.EXE" heading="Hapus kategori ini?" />
@endsection
