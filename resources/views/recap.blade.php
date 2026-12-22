@extends('layouts.app')

@section('title', 'Rekap Bulanan')

@section('content')
    <x-topbar :selection="$selection" page="recap">
        <x-slot:action>
            <a class="button button--blue topbar__action" href="{{ route('recap.download', ['month' => $selection->key()]) }}"><x-icon name="download" />Download CSV</a>
        </x-slot:action>
    </x-topbar>

    <h1 class="sr-only">Rekap Bulanan {{ $selection->label() }}</h1>

    @include('recap.summary')

    <section class="bento" aria-label="Rincian pengeluaran dan perbandingan bulan lalu">
        @include('recap.breakdown')
        @include('recap.comparison')
    </section>
@endsection
