<?php

namespace Fsteltenkamp\TwcssComponents\View\Components\Form;

use Closure;
use Fsteltenkamp\TwcssComponents\Support\SidebarTheme;
use Illuminate\Contracts\View\View;

/**
 * A select with a search field: one value, or several (`multiple`) shown as removable chips.
 * Filters its options in the browser, or, with `search`, leaves the searching to a Livewire
 * property so the server can query large lists (items, players) and re-render the options.
 *
 * The control carries the select's look (it repeats the fltc-form-input-select hook), the
 * list the dropdown menu's (fltc-dropdown-menu / fltc-dropdown-item), so every skin applies.
 */
class Combobox extends Input
{
    public string $normalClasses;

    public string $errorClasses;

    public string $searchClasses;

    public string $menuClasses;

    public string $optionClasses;

    /** @var list<array{value: mixed, label: string, description: string}> */
    public array $normalizedOptions = [];

    /** @var array<string, string> Labels of the options and the selected values, by value as a string. */
    public array $labels = [];

    /**
     * @param  array<int|string, string|array{label?: string, description?: string}>  $options  value => label, or value => [label, description]
     * @param  array<int|string, string>  $selectedLabels  Labels for selected values that are not among `options` (a server search shows a different page)
     * @param  mixed  $value  Initial value without Livewire: a scalar, or a list with `multiple`
     */
    public function __construct(
        public string $id = '',
        public string $name = '',
        public mixed $value = null,
        public string $model = '',
        public bool $live = false,
        public array $options = [],
        public array $selectedLabels = [],
        public bool $multiple = false,
        public string $search = '',
        public string $debounce = '300ms',
        public string $placeholder = '',
        public string $searchPlaceholder = '',
        public string $emptyText = '',
        public bool $clearable = false,
        public bool $required = false,
        public bool $disabled = false,
        public string $color = 'base',
        public string $class = '',
        public string $label = '',
        public string $icon = '',
        public string $iconVariant = 'regular',
        public bool $inline = false,
        public string $note = '',
        public string $wrapperClass = '',
        public string $error = '',
        public string $errorIcon = '',
        public bool $noteToggle = false,
        public string $size = 'md',
    ) {
        if ($this->name === '') {
            $this->name = $this->id;
        }

        if ($this->id === '') {
            $this->id = 'combobox-'.uniqid();
        }

        $this->searchPlaceholder = $searchPlaceholder !== '' ? $searchPlaceholder : __('Search…');
        $this->emptyText = $emptyText !== '' ? $emptyText : __('No results');

        foreach ($options as $optionValue => $option) {
            $normalized = [
                'value' => $optionValue,
                'label' => (string) (is_array($option) ? ($option['label'] ?? $optionValue) : $option),
                'description' => (string) (is_array($option) ? ($option['description'] ?? '') : ''),
            ];

            $this->normalizedOptions[] = $normalized;
            $this->labels[self::key($optionValue)] = $normalized['label'];
        }

        foreach ($selectedLabels as $selectedValue => $selectedLabel) {
            $this->labels[self::key($selectedValue)] ??= (string) $selectedLabel;
        }

        $control = 'flex flex-wrap items-center gap-1 cursor-text text-left';
        $this->normalClasses = $this->getNormalClasses($color, trim($control.' '.$class));
        $this->errorClasses = $this->getErrorClasses(trim($control.' '.$class));

        $this->searchClasses = $this->getNormalClasses($color, 'h-8 py-1 text-sm');

        $this->menuClasses = trim(implode(' ', [
            'fixed z-50 max-h-72 overflow-y-auto rounded-lg border p-1.5 focus:outline-none',
            SidebarTheme::menu($color),
        ]));

        $this->optionClasses = trim(implode(' ', [
            'flex w-full cursor-pointer items-start gap-2 rounded-md px-3 py-2 text-left text-sm transition',
            SidebarTheme::inactive($color),
        ]));
    }

    /**
     * Options and values are matched as strings, so an integer id from Livewire matches the
     * option it came from even after a round trip through the browser.
     */
    public static function key(mixed $value): string
    {
        return (string) $value;
    }

    public function render(): View|Closure|string
    {
        return view('fltc::components.form.combobox');
    }
}
