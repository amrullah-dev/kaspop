@props(['bag', 'field'])
@error($field, $bag)
    <p class="field__error" data-field-error>{{ $message }}</p>
@enderror
