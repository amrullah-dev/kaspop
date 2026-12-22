@props(['id', 'title', 'open' => false])
<dialog {{ $attributes->class('dialog') }} id="{{ $id }}" aria-label="{{ $title }}" @if ($open) data-open-on-load @endif>
    {{ $mascot ?? '' }}
    <div class="window window--dialog">
        <header class="window__bar">
            <span class="window__title">{{ $title }}</span>
            <button class="window__close" type="button" data-dialog-close aria-label="Tutup">×</button>
        </header>
        <div class="window__body">
            {{ $slot }}
        </div>
    </div>
</dialog>
