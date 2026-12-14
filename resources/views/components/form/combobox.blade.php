@php
    $fieldName = $name !== '' ? $name : $id;
    $errorKey = rtrim($fieldName, '[]');
    $hasError = $error !== '' || $errorKey !== '' && ($errors->has($errorKey) || $errors->has($errorKey.'.*'));
    $describedBy = \Fsteltenkamp\TwcssComponents\View\Components\Form\Field::describedBy($id, $note, $hasError, $errorKey);
    $initial = $multiple ? array_values((array) ($value ?? [])) : $value;
    $listId = $id.'-options';
@endphp

<x-fltc::form.field :label="$label" :note="$note" :for="$id" :name="$fieldName" :required="$required" :color="$color" :inline="$inline" :class="$wrapperClass" :error="$error" :errorIcon="$errorIcon" :noteToggle="$noteToggle">
    @isset($aside)
        <x-slot:aside>{{ $aside }}</x-slot:aside>
    @endisset
    <div
        x-data="{
            open: false,
            query: '',
            active: -1,
            multiple: @js($multiple),
            serverSearch: @js($search !== ''),
            value: @if ($model !== '') $wire.$entangle(@js($model), @js($live)) @else @js($initial) @endif,
            labels: @js((object) $labels),
            selected() {
                if (this.multiple) return Array.isArray(this.value) ? this.value : [];
                return this.value === null || this.value === undefined || this.value === '' ? [] : [this.value];
            },
            isSelected(v) { return this.selected().some(s => String(s) === String(v)) },
            labelOf(v) { return this.labels[String(v)] ?? String(v) },
            matches(label) { return this.serverSearch || this.query === '' || label.toLowerCase().includes(this.query.toLowerCase()) },
            options() { return [...this.$refs.list.querySelectorAll('[role=option]:not([hidden])')] },
            pick(el) {
                const v = JSON.parse(el.dataset.value);
                this.labels[String(v)] = el.dataset.label;
                if (this.multiple) {
                    this.value = this.isSelected(v) ? this.selected().filter(s => String(s) !== String(v)) : [...this.selected(), v];
                    this.query = '';
                    this.$refs.search.focus();
                } else {
                    this.value = v;
                    this.close();
                }
            },
            remove(v) { this.value = this.multiple ? this.selected().filter(s => String(s) !== String(v)) : null },
            clear() { this.value = this.multiple ? [] : null },
            show() {
                if (@js($disabled) || this.open) return;
                this.open = true;
                this.active = -1;
                this.$nextTick(() => { this.place(); this.$refs.search.focus() });
            },
            close() { this.open = false; this.query = ''; this.active = -1 },
            move(step) {
                if (! this.open) return this.show();
                const items = this.options();
                if (! items.length) return;
                this.active = (this.active + step + items.length) % items.length;
                items[this.active].scrollIntoView({ block: 'nearest' });
            },
            choose() {
                const items = this.options();
                if (this.active >= 0 && items[this.active]) this.pick(items[this.active]);
            },
            backspace() {
                if (this.multiple && this.query === '' && this.selected().length) this.value = this.selected().slice(0, -1);
            },
            // Fixed coordinates under the control, flipped above without room, like x-fltc::dropdown.
            place() {
                if (! this.open) return;
                const menu = this.$refs.menu;
                const t = this.$refs.control.getBoundingClientRect();
                const gap = 4;
                menu.style.width = t.width + 'px';
                const h = menu.offsetHeight;
                const below = window.innerHeight - t.bottom - gap;
                const up = below < h && t.top - gap > below;
                const st = menu.style;
                st.left = '0px';
                st.top = '0px';
                const origin = menu.getBoundingClientRect();
                st.left = (Math.max(gap, Math.min(t.left, window.innerWidth - t.width - gap)) - origin.left) + 'px';
                st.top = ((up ? t.top - h - gap : t.bottom + gap) - origin.top) + 'px';
            },
            syncRegion(el) {
                for (const attr of ['data-skin', 'data-theme']) {
                    const r = this.$root.closest('[' + attr + ']');
                    const from = r && r !== document.documentElement ? r : null;
                    for (const a of [...el.attributes]) if (a.name === attr || (attr === 'data-theme' && a.name.startsWith('data-theme-'))) el.removeAttribute(a.name);
                    if (from) for (const a of [...from.attributes]) if (a.name === attr || (attr === 'data-theme' && a.name.startsWith('data-theme-'))) el.setAttribute(a.name, a.value);
                }
            },
        }"
        x-on:keydown.escape="close()"
        x-on:scroll.window.capture.passive="place()"
        x-on:resize.window="place()"
        x-on:click.window="if (open && ! $root.contains($event.target) && ! $refs.menu.contains($event.target)) close()"
        class="relative"
    >
        @if ($name !== '' && $model === '')
            <template x-for="v in selected()" :key="String(v)">
                <input type="hidden" name="{{ $multiple ? rtrim($fieldName, '[]').'[]' : $fieldName }}" :value="v" />
            </template>
        @endif

        <div
            x-ref="control"
            {{ $attributes->class([trim($hasError ? $errorClasses : $normalClasses), 'pointer-events-none opacity-60' => $disabled]) }}
            id="{{ $id }}"
            role="combobox"
            tabindex="{{ $disabled ? '-1' : '0' }}"
            aria-haspopup="listbox"
            aria-controls="{{ $listId }}"
            x-bind:aria-expanded="open"
            @if ($disabled) aria-disabled="true" @endif
            @if ($required) aria-required="true" @endif
            @if ($hasError) aria-invalid="true" @endif
            @if ($describedBy !== '') aria-describedby="{{ $describedBy }}" @endif
            x-on:click="open ? close() : show()"
            x-on:keydown.enter.prevent="show()"
            x-on:keydown.space.prevent="show()"
            x-on:keydown.arrow-down.prevent="show()"
        >
            @if ($icon !== '')
                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 {{ $iconClasses() }}">
                    <x-fltc::icon :name="$icon" :variant="$iconVariant" />
                </span>
            @endif

            @if ($multiple)
                <template x-for="v in selected()" :key="String(v)">
                    <x-fltc::badge :color="$color" class="fltc-form-combobox-chip gap-1">
                        <span x-text="labelOf(v)"></span>
                        <button type="button" class="cursor-pointer opacity-70 hover:opacity-100" x-on:click.stop="remove(v)" :aria-label="@js(__('Remove')) + ' ' + labelOf(v)">
                            <x-fltc::icon name="x" />
                        </button>
                    </x-fltc::badge>
                </template>
                <span x-show="! selected().length" class="truncate opacity-60">{{ $placeholder }}</span>
            @else
                <span x-show="selected().length" x-text="selected().length ? labelOf(selected()[0]) : ''" class="truncate"></span>
                <span x-show="! selected().length" class="truncate opacity-60">{{ $placeholder }}</span>
            @endif

            <span class="ml-auto flex items-center gap-1 {{ $iconClasses() }}">
                @if ($clearable)
                    <button type="button" x-show="selected().length" x-on:click.stop="clear()" class="cursor-pointer" aria-label="{{ __('Clear') }}">
                        <x-fltc::icon name="x-circle" />
                    </button>
                @endif
                <x-fltc::icon name="caret-up-down" />
            </span>
        </div>

        <template x-teleport="body"><div x-effect="open && syncRegion($el)"><div class="fltc-dropdown fltc-form-combobox-menu fltc-color-{{ $color }}">
            <div
                x-ref="menu"
                x-show="open"
                x-cloak
                x-transition:enter="transition ease-out duration-100"
                x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100"
                style="display: none;"
                class="fltc-dropdown-menu group/menu {{ $menuClasses }}"
            >
                <div class="mb-1 p-0.5">
                    <input
                        x-ref="search"
                        x-model="query"
                        @if ($search !== '') wire:model.live.debounce.{{ $debounce }}="{{ $search }}" @endif
                        type="search"
                        autocomplete="off"
                        class="fltc-form-input-text fltc-color-{{ $color }} {{ $searchClasses }}"
                        placeholder="{{ $searchPlaceholder }}"
                        aria-label="{{ $searchPlaceholder }}"
                        aria-controls="{{ $listId }}"
                        x-on:keydown.arrow-down.prevent="move(1)"
                        x-on:keydown.arrow-up.prevent="move(-1)"
                        x-on:keydown.enter.prevent="choose()"
                        x-on:keydown.backspace="backspace()"
                        x-on:keydown.tab="close()"
                    />
                </div>
                <ul x-ref="list" id="{{ $listId }}" role="listbox" @if ($multiple) aria-multiselectable="true" @endif @if ($search !== '') wire:loading.class="opacity-60" wire:target="{{ $search }}" @endif>
                    @foreach ($normalizedOptions as $option)
                        <li
                            wire:key="{{ $id }}-option-{{ $option['value'] }}"
                            role="option"
                            data-value="{{ json_encode($option['value']) }}"
                            data-label="{{ $option['label'] }}"
                            x-bind:hidden="! matches(@js($option['label'].' '.$option['description']))"
                            x-bind:aria-selected="isSelected(@js($option['value']))"
                            x-bind:data-active="options().indexOf($el) === active"
                            x-on:click="pick($el)"
                            x-on:mousemove="active = options().indexOf($el)"
                            class="fltc-dropdown-item fltc-form-combobox-option fltc-color-{{ $color }} {{ $optionClasses }} data-[active=true]:ring-2"
                        >
                            <span class="flex w-4 shrink-0 justify-center pt-0.5" x-show="isSelected(@js($option['value']))">
                                <x-fltc::icon name="check" />
                            </span>
                            <span class="w-4 shrink-0" x-show="! isSelected(@js($option['value']))"></span>
                            <span class="min-w-0">
                                <span class="block truncate">{{ $option['label'] }}</span>
                                @if ($option['description'] !== '')
                                    <span class="block truncate text-xs opacity-70">{{ $option['description'] }}</span>
                                @endif
                            </span>
                        </li>
                    @endforeach
                </ul>
                <p class="fltc-form-combobox-empty px-3 py-2 text-sm opacity-70 group-has-[[role=option]:not([hidden])]/menu:hidden">{{ $emptyText }}</p>
            </div>
        </div></div></template>
    </div>
</x-fltc::form.field>
