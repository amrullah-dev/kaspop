@use('App\Enums\TransactionType')
@use('App\Support\Icons')
@php
    // Input lama hanya dipakai jika form ini yang gagal divalidasi.
    $failed = $errors->category->any();
    $old = fn (string $key, string $default = ''): string => $failed && is_scalar(old($key)) ? (string) old($key) : $default;
    $editingId = (int) $old('category_id');
    $type = TransactionType::tryFrom($old('type')) ?? TransactionType::Expense;
@endphp
<x-dialog id="category-dialog" title="KATEGORI.EXE" :open="$failed">
    <form class="form" id="category-form" method="post"
        action="{{ $editingId > 0 ? route('categories.update', $editingId) : route('categories.store') }}">
        @csrf
        <input type="hidden" name="_method" value="PUT" @disabled($editingId === 0)>
        <input type="hidden" name="category_id" value="{{ $editingId ?: '' }}">
        <input type="hidden" name="type" value="{{ $type->value }}">

        <h2 class="heading" data-category-heading>{{ $editingId > 0 ? 'Edit kategori '.$type->label() : 'Kategori '.$type->label().' baru' }}</h2>

        <div class="field">
            <label class="field__label" for="category-name">Nama Kategori</label>
            <input class="input" id="category-name" type="text" name="name" maxlength="40" autocomplete="off" placeholder="Misalnya kesehatan" value="{{ $old('name') }}" required>
            <x-field-error bag="category" field="name" />
        </div>

        <fieldset class="field">
            <legend class="field__label">Pilih Ikon</legend>
            <div class="icon-grid">
                @foreach (Icons::CATEGORY as $icon => $label)
                    <label class="category-option" title="{{ $label }}">
                        <input class="sr-only" type="radio" name="icon" value="{{ $icon }}" aria-label="{{ $label }}" required @checked($old('icon', 'category') === $icon)>
                        <span><x-icon :name="$icon" /></span>
                    </label>
                @endforeach
            </div>
            <x-field-error bag="category" field="icon" />
        </fieldset>

        <footer class="form__actions">
            <button class="button button--white" type="button" data-dialog-close>Batal</button>
            <button class="button button--blue" type="submit"><x-icon name="check" />Simpan Kategori</button>
        </footer>
    </form>
</x-dialog>
