<div
    {{ $attributes->class([$classList])->merge(['wire:key' => 'fltc-tree-'.md5(json_encode($nodes))]) }}
    x-data="{
        nodes: @js($nodes),
        open: {},
        query: '',
        limit: @js($limit),
        init() {
            const expand = @js($expand);
            this.nodes.forEach(n => { if (n.n && n.d < expand) this.open[n.i] = true; });
        },
        toggle(n) {
            this.open[n.i] = ! this.isOpen(n);
        },
        isOpen(n) {
            return this.open[n.i] ?? false;
        },
        {{-- Visible rows: without a search the open branches; with one the matching rows, their parents (forced open) and the open subtrees of matching branches. --}}
        get view() {
            const q = this.query.trim().toLowerCase();
            const rows = [];
            let total = 0;
            const push = (n, hit, opened) => { total++; if (rows.length < this.limit) rows.push({ n, hit, opened }); };
            let skip = Infinity;
            if (q === '') {
                for (const n of this.nodes) {
                    if (n.d > skip) continue;
                    skip = Infinity;
                    const opened = n.n > 0 && this.isOpen(n);
                    push(n, false, opened);
                    if (n.n && ! opened) skip = n.d;
                }
                return { rows, total };
            }
            const keep = new Set();
            for (let k = this.nodes.length - 1; k >= 0; k--) {
                const n = this.nodes[k];
                if (keep.has(n.i) || n.t.includes(q)) {
                    keep.add(n.i);
                    const cut = n.i.lastIndexOf('.');
                    if (cut > 0) keep.add(n.i.slice(0, cut));
                }
            }
            let inHit = -1;
            for (const n of this.nodes) {
                if (inHit >= 0 && n.d <= inHit) inHit = -1;
                if (n.d > skip) continue;
                skip = Infinity;
                if (inHit >= 0) {
                    const opened = n.n > 0 && this.isOpen(n);
                    push(n, false, opened);
                    if (n.n && ! opened) skip = n.d;
                    continue;
                }
                if (! keep.has(n.i)) continue;
                const hit = n.t.includes(q);
                const opened = n.n > 0 && (hit ? this.isOpen(n) : true);
                push(n, hit, opened);
                if (hit) {
                    inHit = n.d;
                    if (n.n && ! opened) skip = n.d;
                }
            }
            return { rows, total };
        },
        copyText(text) {
            navigator.clipboard?.writeText(text).then(() => {
                window.dispatchEvent(new CustomEvent('fltc:toast', { detail: { title: @js(__('Copied to the clipboard')), message: text, color: 'success', icon: 'ph ph-check' } }));
            });
        },
    }"
>
    @if ($search)
        <x-fltc::form.input.text :id="'fltc-tree-search-'.substr(md5(json_encode($nodes)), 0, 8)" name="fltc-tree-search" size="sm" x-model.debounce.150ms="query" :placeholder="$searchPlaceholder !== '' ? $searchPlaceholder : __('Search…')" :color="$color" class="fltc-tree-search" />
    @endif

    <div role="tree" class="fltc-tree-rows overflow-auto" @if ($maxHeight !== '') style="max-height: {{ $maxHeight }};" @endif>
        <template x-for="row in view.rows" :key="row.n.i">
            <div
                role="treeitem"
                class="fltc-tree-row {{ $rowClasses }}"
                x-bind:aria-level="row.n.d + 1"
                x-bind:aria-expanded="row.n.n ? row.opened.toString() : null"
                x-bind:style="'padding-left: ' + (row.n.d * 1.25 + 0.25) + 'rem'"
            >
                <button type="button" x-show="row.n.n" x-on:click="toggle(row.n)" class="fltc-tree-toggle flex size-5 shrink-0 items-center justify-center rounded" x-bind:aria-label="row.opened ? @js(__('Close')) : @js(__('Details'))">
                    <x-fltc::icon name="caret-right" class="transition-transform duration-150" x-bind:class="row.opened && 'rotate-90'" />
                </button>
                <span x-show="! row.n.n" class="size-5 shrink-0"></span>
                <span class="fltc-tree-label rounded px-0.5 {{ $labelClasses }}" x-bind:class="row.hit && @js($hitClasses)" x-bind:role="row.n.n ? 'button' : null" x-on:click="row.n.n && toggle(row.n)" x-text="row.n.l"></span>
                <span x-show="row.n.n" class="fltc-tree-count {{ $hintClasses }}" x-text="'(' + row.n.n + ')'"></span>
                <span x-show="row.n.v !== null" class="fltc-tree-value {{ $valueClasses }}" x-bind:title="row.n.v" x-text="row.n.v === '' ? '–' : row.n.v"></span>
                <span x-show="row.n.h !== ''" class="fltc-tree-hint {{ $hintClasses }}" x-bind:title="row.n.h" x-text="row.n.h"></span>
                @if ($copy)
                    <span class="ml-auto shrink-0" x-show="row.n.c !== ''">
                        <x-fltc::button variant="ghost" square height="xs" :color="$color" icon="copy" class="fltc-tree-copy" x-on:click="copyText(row.n.c)" :aria-label="__('Copy')" x-bind:title="row.n.c" />
                    </span>
                @endif
            </div>
        </template>
        <p x-show="view.total === 0" class="fltc-tree-empty px-1 py-2 {{ $hintClasses }}">{{ $empty !== '' ? $empty : $slot }}</p>
        <p x-show="view.total > view.rows.length" class="fltc-tree-more px-1 py-2 {{ $hintClasses }}" x-text="'… ' + (view.total - view.rows.length) + ' ' + @js(__('more'))"></p>
    </div>
</div>
