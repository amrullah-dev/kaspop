@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <x-topbar :selection="$selection" page="dashboard">
        @include('dashboard.search')
        <x-slot:action>
            <button class="button button--yellow topbar__action" type="button" data-transaction-create>+ Catat Transaksi</button>
        </x-slot:action>
    </x-topbar>

    <section class="bento" aria-label="Ringkasan bulan dan budget">
        @include('dashboard.balance')
        @include('dashboard.budget')
    </section>

    <section class="bento" aria-label="Arus kas mingguan dan kategori teratas">
        @include('dashboard.weekly-chart')
        @include('dashboard.top-categories')
    </section>

    @include('dashboard.history')

    @include('dashboard.transaction-dialog')
    @include('dashboard.budget-dialog')
    <x-delete-dialog title="HAPUS_TRANSAKSI.EXE" heading="Hapus transaksi ini?" />
@endsection
