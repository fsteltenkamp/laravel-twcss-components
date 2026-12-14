@php($width = \Fsteltenkamp\TwcssComponents\View\Components\Sparkline::WIDTH)
@php($height = \Fsteltenkamp\TwcssComponents\View\Components\Sparkline::HEIGHT)
<svg
    {{ $attributes->class([$classList]) }}
    viewBox="0 0 {{ $width }} {{ $height }}"
    preserveAspectRatio="none"
    role="img"
    @if (filled($summary) || filled($label)) aria-label="{{ filled($summary) ? $summary : $label }}" @endif
>
    <line x1="0" x2="{{ $width }}" y1="{{ $height - 0.5 }}" y2="{{ $height - 0.5 }}" class="{{ $baselineClasses }}" stroke="currentColor" stroke-width="1" vector-effect="non-scaling-stroke" />
    @if ($thresholdY !== null)
        <line x1="0" x2="{{ $width }}" y1="{{ $thresholdY }}" y2="{{ $thresholdY }}" class="{{ $thresholdClasses }}" stroke="currentColor" stroke-opacity="0.6" stroke-width="1" stroke-dasharray="3 3" vector-effect="non-scaling-stroke" />
    @endif
    @if ($path !== '')
        <path d="{{ $path }}" fill="none" class="{{ $lineClasses }}" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" vector-effect="non-scaling-stroke" />
        <path d="M{{ $last['x'] }} {{ $last['y'] }}h0" class="{{ $markerClasses }}" stroke="currentColor" stroke-width="6" stroke-linecap="round" vector-effect="non-scaling-stroke" />
        @foreach ($columns as $column)
            <rect x="{{ $column['x'] }}" y="0" width="{{ $column['width'] }}" height="{{ $height }}" class="{{ $columnClasses }}">
                <title>{{ $column['title'] }}</title>
            </rect>
        @endforeach
    @endif
</svg>
