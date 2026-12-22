@use('App\Enums\TransactionType')
@php
    // Input lama hanya dipakai jika form ini yang gagal divalidasi.
    $failed = $errors->transaction->any();
    $old = fn (string $key, string $default = ''): string => $failed && is_scalar(old($key)) ? (string) old($key) : $default;
    $editingId = (int) $old('transaction_id');
    $selectedType = TransactionType::tryFrom($old('type')) ?? TransactionType::Expense;
    $today = today()->toDateString();
@endphp
<x-dialog id="transaction-dialog" title="INPUT_TRANSAKSI.EXE" :open="$failed">
    <x-slot:mascot>
        @foreach (['income' => ['cash-rain', 'Asik, cuan masuk!'], 'expense' => ['thinking', 'Catat pengeluaran?']] as $type => [$pose, $speech])
            <div class="dialog__mascot" data-type-panel="{{ $type }}" @if ($type !== $selectedType->value) hidden @endif>
                <span class="dialog__speech">{{ $speech }}</span>
                <x-mascot class="sticker" :pose="$pose" />
            </div>
        @endforeach
    </x-slot:mascot>

    <form class="form" id="transaction-form" method="post"
        action="{{ $editingId > 0 ? route('transactions.update', $editingId) : route('transactions.store') }}"
        data-store-url="{{ route('transactions.store') }}" data-today="{{ $today }}">
        @csrf
        <input type="hidden" name="_method" value="PUT" @disabled($editingId === 0)>
        <input type="hidden" name="transaction_id" value="{{ $editingId ?: '' }}">

        <fieldset class="field">
            <legend class="sr-only">Jenis transaksi</legend>
            <div class="segmented">
                @foreach (TransactionType::cases() as $type)
                    <label class="segmented__option">
                        <input class="sr-only" type="radio" name="type" value="{{ $type->value }}" @checked($type === $selectedType)>
                        <span><x-icon :name="$type === TransactionType::Income ? 'arrow_downward' : 'arrow_upward'" />{{ $type->label() }}</span>
                    </label>
                @endforeach
            </div>
            <x-field-error bag="transaction" field="type" />
        </fieldset>

        <div class="field">
            <label class="field__label" for="transaction-amount">Nominal Transaksi</label>
            <div class="amount-input">
                <span aria-hidden="true">Rp</span>
                <input id="transaction-amount" type="text" name="amount" inputmode="numeric" autocomplete="off" placeholder="0" value="{{ $old('amount') }}" required data-rupiah-input>
            </div>
            <x-field-error bag="transaction" field="amount" />
        </div>

        <div class="field">
            <label class="field__label" for="transaction-title">Nama Transaksi</label>
            <input class="input" id="transaction-title" type="text" name="title" maxlength="80" autocomplete="off" placeholder="Misalnya kopi susu" value="{{ $old('title') }}" required>
            <x-field-error bag="transaction" field="title" />
        </div>

        @foreach (TransactionType::cases() as $type)
            <fieldset class="field" data-type-panel="{{ $type->value }}" @if ($type !== $selectedType) hidden disabled @endif>
                <legend class="field__label">Pilih Kategori</legend>
                <div class="category-grid">
                    @foreach ($categoriesByType->get($type->value, []) as $category)
                        {{-- Kategori arsip hanya muncul saat mengedit transaksi yang masih memakainya. --}}
                        <label class="category-option" @if ($category->archived_at) data-archived-category @if ($old('category_id') !== (string) $category->id) hidden @endif @endif>
                            <input class="sr-only" type="radio" name="category_id" value="{{ $category->id }}" required @checked($old('category_id') === (string) $category->id)>
                            <span><x-icon :name="$category->icon" />{{ $category->name }}</span>
                        </label>
                    @endforeach
                </div>
            </fieldset>
        @endforeach
        <x-field-error bag="transaction" field="category_id" />

        <div class="form__row">
            <div class="field">
                <label class="field__label" for="transaction-date">Tanggal</label>
                <input class="input mono" id="transaction-date" type="date" name="date" min="2000-01-01" max="{{ $today }}" value="{{ $old('date', $today) }}" required>
                <x-field-error bag="transaction" field="date" />
            </div>
            <div class="field">
                <label class="field__label" for="transaction-note">Catatan (opsional)</label>
                <input class="input" id="transaction-note" type="text" name="note" maxlength="200" autocomplete="off" placeholder="Catatan singkat..." value="{{ $old('note') }}">
                <x-field-error bag="transaction" field="note" />
            </div>
        </div>

        <footer class="form__actions">
            <button class="button button--white" type="button" data-dialog-close>Batal</button>
            <button class="button button--blue" type="submit"><x-icon name="check" />Simpan Transaksi</button>
        </footer>
    </form>
</x-dialog>
