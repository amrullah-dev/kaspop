@props(['pose', 'alt' => ''])
<img {{ $attributes }} src="{{ asset("images/mascot/{$pose}.webp") }}" alt="{{ $alt }}">
