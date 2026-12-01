<?php

namespace Fsteltenkamp\TwcssComponents\View\Components;

use Closure;
use Fsteltenkamp\TwcssComponents\Support\SidebarTheme;
use Fsteltenkamp\TwcssComponents\View\Component;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\View as ViewFacade;

/**
 * A menu that opens from any trigger (Alpine). Items are x-fltc::dropdown.item and
 * inherit this theme. Unlike nav.navbar.dropdown it is not tied to the navbar.
 *
 * The menu is position: fixed and placed against the trigger when it opens (and on
 * scroll/resize), so scrolling or overflow-hidden ancestors such as a table wrapper
 * cannot clip it. It stays in the DOM where it is declared, so data-theme/data-skin
 * regions still apply, and flips to the other side when there is no room.
 */
class Dropdown extends Component
{
    public string $classList;
    public string $menuClasses;

    public function __construct(
        public string $color = 'base',
        public string $align = 'left',
        public string $position = 'bottom',
        public string $width = 'md',
    ) {
        // Only the transform origin; the coordinates are set by the view's place().
        $originMap = [
            'bottom' => ['left' => 'origin-top-left', 'right' => 'origin-top-right'],
            'top'    => ['left' => 'origin-bottom-left', 'right' => 'origin-bottom-right'],
        ];

        // auto: as wide as the content, at least the trigger (min-width set in place())
        $widthMap = [
            'sm'   => 'w-40',
            'md'   => 'w-56',
            'lg'   => 'w-72',
            'auto' => 'w-max',
        ];

        $this->align = isset($originMap['bottom'][$align]) ? $align : 'left';
        $this->position = isset($originMap[$position]) ? $position : 'bottom';

        $this->classList = 'relative inline-block text-left';

        $this->menuClasses = trim(implode(' ', [
            'fixed z-50 overflow-hidden rounded-lg border p-1.5 focus:outline-none',
            $originMap[$this->position][$this->align],
            $widthMap[$width] ?? $widthMap['md'],
            SidebarTheme::menu($color),
        ]));
    }

    public function render(): View|Closure|string
    {
        ViewFacade::share('fltcDropdownColor', $this->color);

        return view('fltc::components.dropdown');
    }
}
