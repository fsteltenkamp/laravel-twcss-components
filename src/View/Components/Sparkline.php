<?php

namespace Fsteltenkamp\TwcssComponents\View\Components;

use Closure;
use Fsteltenkamp\TwcssComponents\Support\Shades;
use Fsteltenkamp\TwcssComponents\View\Component;
use Illuminate\Contracts\View\View;

/**
 * A small line chart of evenly spaced values (oldest first): `null` leaves a gap, a dashed
 * line marks `threshold`, the latest value gets a dot (in `dangerColor` when past the
 * threshold), and each value shows its `titles` entry on hover.
 *
 * Drawn in a WIDTH × HEIGHT box stretched to the container; strokes do not scale.
 */
class Sparkline extends Component
{
    public const int WIDTH = 240;

    public const int HEIGHT = 32;

    /** Room above and below the line so the stroke and end marker are not clipped. */
    private const int PADDING = 3;

    public string $classList;

    public string $lineClasses;

    public string $baselineClasses;

    public string $thresholdClasses;

    public string $markerClasses;

    public string $columnClasses;

    public string $path = '';

    public ?float $thresholdY = null;

    /** @var array{x: float, y: float}|null */
    public ?array $last = null;

    /** @var list<array{x: float, width: float, title: string}> */
    public array $columns = [];

    /**
     * @param  list<float|int|null>  $values  Evenly spaced samples, oldest first; null is a gap.
     * @param  list<string>  $titles  Hover text per value (same order); empty: the value.
     * @param  ?float  $threshold  Values past it are a problem: below it when `$below`, above it otherwise.
     * @param  ?float  $max  Top of the scale at least; otherwise the highest value or threshold.
     */
    public function __construct(
        public array $values = [],
        public array $titles = [],
        public string $label = '',
        public string $summary = '',
        public ?float $threshold = null,
        public bool $below = false,
        public float $min = 0,
        public ?float $max = null,
        public string $color = 'base',
        public string $dangerColor = 'danger',
        public string $size = 'md',
    ) {
        $sizeMap = ['sm' => 'h-6', 'md' => 'h-8', 'lg' => 'h-12'];

        $this->classList = 'block w-full overflow-visible '.($sizeMap[$size] ?? $sizeMap['md']);
        $this->lineClasses = 'fltc-sparkline-line '.Shades::tertiary($color);
        $this->baselineClasses = 'fltc-sparkline-baseline '.Shades::faint('base');
        $this->thresholdClasses = 'fltc-sparkline-threshold '.Shades::tertiary($dangerColor);
        $this->columnClasses = 'fltc-sparkline-column fill-transparent hover:fill-current hover:opacity-10 '.Shades::tertiary($color);

        $count = count($values);
        $numbers = array_values(array_filter($values, fn (mixed $value): bool => $value !== null));

        $this->markerClasses = 'fltc-sparkline-marker '.Shades::tertiary($color);

        if ($count === 0 || $numbers === []) {
            return;
        }

        $top = max([...$numbers, $threshold ?? $min, $max ?? $min]);
        $range = ($top - $this->min) ?: 1.0;
        $step = self::WIDTH / $count;

        $x = fn (int $index): float => round(($index + 0.5) * $step, 2);
        $y = fn (float $value): float => round(self::PADDING + (1 - (min(max($value, $this->min), $top) - $this->min) / $range) * (self::HEIGHT - 2 * self::PADDING), 2);

        $segmentLength = 0;
        $lastIndex = null;

        foreach ($values as $index => $value) {
            if ($value === null) {
                if ($segmentLength === 1) {
                    $this->path .= 'h0';
                }
                $segmentLength = 0;

                continue;
            }

            $this->path .= ($segmentLength === 0 ? 'M' : 'L').$x($index).' '.$y((float) $value);
            $segmentLength++;
            $lastIndex = $index;

            $this->columns[] = [
                'x' => round($index * $step, 2),
                'width' => round($step, 2),
                'title' => $titles[$index] ?? (string) $value,
            ];
        }

        if ($segmentLength === 1) {
            $this->path .= 'h0';
        }

        $lastValue = (float) $values[$lastIndex];
        $this->last = ['x' => $x($lastIndex), 'y' => $y($lastValue)];
        $this->thresholdY = $threshold !== null ? $y($threshold) : null;

        if ($threshold !== null && ($below ? $lastValue < $threshold : $lastValue > $threshold)) {
            $this->markerClasses = 'fltc-sparkline-marker '.Shades::tertiary($dangerColor);
        }
    }

    public function render(): View|Closure|string
    {
        return view('fltc::components.sparkline');
    }
}
