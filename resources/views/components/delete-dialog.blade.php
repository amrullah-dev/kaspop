@props(['title', 'heading'])
{{-- Action dan nama item diisi js/components/delete-dialog.js. --}}
<x-dialog class="dialog--small" id="delete-dialog" :title="$title">
    <form class="form" id="delete-form" method="post">
        @csrf
        @method('DELETE')
        <div>
            <h2 class="heading">{{ $heading }}</h2>
            <p class="text-muted"><strong data-delete-label></strong> akan dihapus permanen dan tidak bisa dikembalikan.</p>
        </div>
        <footer class="form__actions">
            <button class="button button--white" type="button" data-dialog-close>Batal</button>
            <button class="button button--danger" type="submit"><x-icon name="delete" />Hapus</button>
        </footer>
    </form>
</x-dialog>
