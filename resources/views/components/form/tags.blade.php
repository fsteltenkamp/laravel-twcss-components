@php
    $fieldName = $name !== '' ? $name : $id;
    $errorKey = rtrim($fieldName, '[]');
    $hasError = $error !== '' || $errorKey !== '' && ($errors->has($errorKey) || $errors->has($errorKey.'.*'));
    $describedBy = \Fsteltenkamp\TwcssComponents\View\Components\Form\Field::describedBy($id, $note, $hasError, $errorKey);
    $listId = $id.'-suggestions';
@endphp

<x-fltc::form.field :label="$label" :note="$note" :for="$id" :name="$fieldName" :required="$required" :color="$color" :inline="$inline" :class="$wrapperClass" :error="$error" :errorIcon="$errorIcon" :noteToggle="$noteToggle">
    @isset($aside)
        <x-slot:aside>{{ $aside }}</x-slot:aside>
    @endisset
    <div
        x-data="{
            text: '',
            tags: @if ($model !== '') $wire.$entangle(@js($model), @js($live)) @else @js(array_values($value)) @endif,
            list() { return Array.isArray(this.tags) ? this.tags : [] },
            add() {
                const parts = this.text.split(',').map(t => t.trim()).filter(t => t !== '');
                let next = [...this.list()];
                for (const part of parts) if (! @js($unique) || ! next.includes(part)) next.push(part);
                this.tags = next;
                this.text = '';
            },
            remove(index) { this.tags = this.list().filter((_, i) => i !== index) },
            backspace() { if (this.text === '' && this.list().length) this.remove(this.list().length - 1) },
        }"
        {{ $attributes->class([trim($hasError ? $errorClasses : $normalClasses), 'pointer-events-none opacity-60' => $disabled]) }}
        x-on:click="$refs.input.focus()"
    >
        @if ($name !== '' && $model === '')
            <template x-for="tag in list()" :key="tag">
                <input type="hidden" name="{{ rtrim($fieldName, '[]') }}[]" :value="tag" />
            </template>
        @endif

        @if ($icon !== '')
            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 {{ $iconClasses() }}">
                <x-fltc::icon :name="$icon" :variant="$iconVariant" />
            </span>
        @endif

        <template x-for="(tag, index) in list()" :key="tag + index">
            <x-fltc::badge :color="$color" class="fltc-form-tags-chip gap-1">
                <span x-text="tag"></span>
                @unless ($disabled)
                    <button type="button" class="cursor-pointer opacity-70 hover:opacity-100" x-on:click.stop="remove(index)" :aria-label="@js(__('Remove')) + ' ' + tag">
                        <x-fltc::icon name="x" />
                    </button>
                @endunless
            </x-fltc::badge>
        </template>

        <input
            x-ref="input"
            x-model="text"
            id="{{ $id }}"
            type="text"
            autocomplete="off"
            class="min-w-24 flex-1 border-0 bg-transparent p-0 focus:outline-none focus:ring-0"
            @if ($placeholder !== '') placeholder="{{ $placeholder }}" @endif
            @if ($suggestions !== []) list="{{ $listId }}" @endif
            @disabled($disabled)
            @if ($hasError) aria-invalid="true" @endif
            @if ($describedBy !== '') aria-describedby="{{ $describedBy }}" @endif
            x-on:keydown.enter.prevent="add()"
            x-on:keydown.comma.prevent="add()"
            x-on:keydown.backspace="backspace()"
            x-on:blur="add()"
        />

        @if ($suggestions !== [])
            <datalist id="{{ $listId }}">
                @foreach ($suggestions as $suggestionKey => $suggestion)
                    <option value="{{ is_string($suggestionKey) ? $suggestionKey : $suggestion }}">{{ $suggestion }}</option>
                @endforeach
            </datalist>
        @endif
    </div>
</x-fltc::form.field>
