@use('App\Support\Format')
@use('App\Support\Segments')
@props(['label', 'ratio'])
<div @class(['segments', 'segments--over' => $ratio > 1])
    role="progressbar" aria-label="{{ $label }}" aria-valuemin="0" aria-valuemax="100"
    aria-valuenow="{{ min(100, (int) round($ratio * 100)) }}" aria-valuetext="{{ Format::percent($ratio) }}">
    @foreach (range(1, Segments::COUNT) as $segment)
        <span @class(['segments__item', 'segments__item--filled' => $segment <= Segments::filled($ratio)])></span>
    @endforeach
</div>
