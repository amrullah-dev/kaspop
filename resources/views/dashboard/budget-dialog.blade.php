@php
    $failed = $errors->budget->any();
    $oldAmount = $failed && is_scalar(old('amount')) ? (string) old('amount') : null;
@endphp
<x-dialog class="dialog--small" id="budget-dialog" title="ATUR_BUDGET.EXE" :open="$failed">
    <form class="form" method="post" action="{{ route('budget.update') }}">
        @csrf
        @method('PUT')
        <input type="hidden" name="month" value="{{ $selection->key() }}">
        <div class="field">
            <label class="field__label" for="budget-amount">Budget {{ $selection->label() }}</label>
            <div class="amount-input">
                <span aria-hidden="true">Rp</span>
                <input id="budget-amount" type="text" name="amount" inputmode="numeric" autocomplete="off" placeholder="0" value="{{ $oldAmount ?? $report->budget?->amount }}" required data-rupiah-input>
            </div>
            <x-field-error bag="budget" field="amount" />
            <x-field-error bag="budget" field="month" />
        </div>
        <p class="text-muted">Budget ini juga dipakai bulan-bulan berikutnya, sampai kamu mengubahnya lagi.</p>
        <footer class="form__actions">
            <button class="button button--white" type="button" data-dialog-close>Batal</button>
            <button class="button button--blue" type="submit"><x-icon name="check" />Simpan Budget</button>
        </footer>
    </form>
</x-dialog>
