<div
    x-data="{
        open: false,
        toggle() { this.open ? this.close() : this.show() },
        show() {
            this.open = true;
            this.$nextTick(() => this.place());
        },
        // Fixed coordinates next to the trigger: not clipped by overflow ancestors (tables).
        // Flips to the other side without room, stays inside the viewport, and corrects for
        // an ancestor that makes itself the containing block (transform, filter, e.g. a drawer).
        place() {
            if (! this.open) return;
            const menu = this.$refs.menu;
            const t = this.$refs.trigger.getBoundingClientRect();
            const gap = 4;
            if (@js($width) === 'auto') menu.style.minWidth = t.width + 'px';
            const w = menu.offsetWidth;
            const h = menu.offsetHeight;
            const below = window.innerHeight - t.bottom - gap;
            const above = t.top - gap;
            const up = @js($position) === 'top' ? (above >= h || above > below) : (below < h && above > below);
            let left = @js($align) === 'right' ? t.right - w : t.left;
            left = Math.max(gap, Math.min(left, window.innerWidth - w - gap));
            const top = up ? t.top - h - gap : t.bottom + gap;
            // Where 0/0 lands (normally the viewport corner), measured without the enter
            // transition and its scale, which would otherwise skew the reading.
            const st = menu.style;
            const saved = [st.transition, st.scale, st.translate, st.transform];
            st.transition = st.scale = st.translate = st.transform = 'none';
            st.left = '0px';
            st.top = '0px';
            const origin = menu.getBoundingClientRect();
            [st.transition, st.scale, st.translate, st.transform] = saved;
            st.left = (left - origin.left) + 'px';
            st.top = (top - origin.top) + 'px';
        },
        // Teleported: the menu's wrapper takes the skin/theme of the region the dropdown
        // is written in (copied on every open), like x-fltc::modal.
        syncRegion(el) {
            for (const attr of ['data-skin', 'data-theme']) {
                const r = this.$root.closest('[' + attr + ']');
                const from = r && r !== document.documentElement ? r : null;
                for (const a of [...el.attributes]) if (a.name === attr || (attr === 'data-theme' && a.name.startsWith('data-theme-'))) el.removeAttribute(a.name);
                if (from) for (const a of [...from.attributes]) if (a.name === attr || (attr === 'data-theme' && a.name.startsWith('data-theme-'))) el.setAttribute(a.name, a.value);
            }
        },
        close(focusTrigger = false) {
            if (! this.open) return;
            this.open = false;
            if (focusTrigger) this.$refs.trigger.querySelector('button, a, [tabindex]')?.focus();
        },
        focusItem(step) {
            const items = [...this.$refs.menu.querySelectorAll('[role=menuitem]:not([disabled]):not([aria-disabled=true])')];
            if (! items.length) return;
            const index = items.indexOf(document.activeElement);
            items[(index + step + items.length) % items.length].focus();
        },
    }"
    x-on:keydown.escape.window="close(true)"
    x-on:scroll.window.capture.passive="place()"
    x-on:resize.window="place()"
    x-on:click.window="if (open && ! $root.contains($event.target) && ! $refs.menu.contains($event.target)) close()"
    {{ $attributes->class([$classList]) }}
>
    <div
        x-ref="trigger"
        class="fltc-dropdown-trigger"
        x-on:click="toggle()"
        x-on:keydown.arrow-down.prevent="show(); $nextTick(() => focusItem(1))"
        aria-haspopup="menu"
        x-bind:aria-expanded="open"
    >
        {{ $trigger }}
    </div>

    {{-- Teleported out of overflow and clip-path ancestors. The outer wrapper takes the region's
         data-skin/data-theme*, the inner one repeats the hooks the skins style the menu through. --}}
    @if ($teleport)<template x-teleport="body"><div x-effect="open && syncRegion($el)"><div class="fltc-dropdown fltc-color-{{ $color }}">@endif
    <div
        x-ref="menu"
        x-show="open"
        x-cloak
        x-transition:enter="transition ease-out duration-100"
        x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-75"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95"
        x-on:keydown.arrow-down.prevent="focusItem(1)"
        x-on:keydown.arrow-up.prevent="focusItem(-1)"
        x-on:click="if ($event.target.closest('[role=menuitem]')) close()"
        role="menu"
        style="display: none;"
        class="fltc-dropdown-menu {{ $menuClasses }}"
    >
        {{ $slot }}
    </div>
    @if ($teleport)</div></div></template>@endif
</div>
