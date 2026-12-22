@php($isArchived = $category->archived_at !== null)
<li class="categories__item">
    <span class="tile"><x-icon :name="$category->icon" /></span>
    <span class="categories__name">
        {{ $category->name }}
        <small class="settings-usage">{{ $isArchived ? $category->type->label().', ' : '' }}{{ $category->transactions_count > 0 ? $category->transactions_count.' transaksi' : 'belum dipakai' }}</small>
    </span>

    @if ($isArchived)
        <form method="post" action="{{ route('categories.restore', $category) }}">
            @csrf
            @method('PUT')
            <button class="icon-button" type="submit" title="Pulihkan" aria-label="Pulihkan {{ $category->name }}"><x-icon name="unarchive" /></button>
        </form>
    @else
        <button class="icon-button" type="button" title="Edit" aria-label="Edit {{ $category->name }}"
            data-category-edit
            data-url="{{ route('categories.update', $category) }}"
            data-id="{{ $category->id }}"
            data-type="{{ $category->type->value }}"
            data-heading="Edit kategori {{ $category->type->label() }}"
            data-name="{{ $category->name }}"
            data-icon="{{ $category->icon }}"><x-icon name="edit" /></button>
    @endif

    @if ($category->transactions_count === 0)
        <button class="icon-button" type="button" title="Hapus" aria-label="Hapus {{ $category->name }}"
            data-delete-url="{{ route('categories.destroy', $category) }}"
            data-delete-name="{{ $category->name }}"><x-icon name="delete" /></button>
    @elseif (! $isArchived)
        {{-- Tanpa konfirmasi karena arsip bisa dipulihkan. --}}
        <form method="post" action="{{ route('categories.destroy', $category) }}">
            @csrf
            @method('DELETE')
            <button class="icon-button" type="submit" title="Arsipkan" aria-label="Arsipkan {{ $category->name }}"><x-icon name="archive" /></button>
        </form>
    @endif
</li>
