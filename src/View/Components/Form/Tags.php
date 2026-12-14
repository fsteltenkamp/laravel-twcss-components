<?php

namespace Fsteltenkamp\TwcssComponents\View\Components\Form;

use Closure;
use Illuminate\Contracts\View\View;

/**
 * A list of short strings (tags, ids, aliases) typed into one field: Enter or a comma adds
 * the text as a chip, Backspace in the empty field removes the last one. Bound to a Livewire
 * array property with `model`, or submitted as `name[]`.
 *
 * The control carries the text input's look (it repeats the fltc-form-input-text hook).
 */
class Tags extends Input
{
    public string $normalClasses;

    public string $errorClasses;

    /**
     * @param  list<string>  $value  Initial tags without Livewire
     * @param  array<int|string, string>  $suggestions  Values the browser offers while typing (a datalist)
     */
    public function __construct(
        public string $id = '',
        public string $name = '',
        public array $value = [],
        public string $model = '',
        public bool $live = false,
        public array $suggestions = [],
        public bool $unique = true,
        public bool $mono = false,
        public string $placeholder = '',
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
            $this->id = 'tags-'.uniqid();
        }

        $control = trim('flex flex-wrap items-center gap-1 cursor-text '.($mono ? 'font-mono ' : '').$class);
        $this->normalClasses = $this->getNormalClasses($color, $control);
        $this->errorClasses = $this->getErrorClasses($control);
    }

    public function render(): View|Closure|string
    {
        return view('fltc::components.form.tags');
    }
}
