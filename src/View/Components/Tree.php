<?php

namespace Fsteltenkamp\TwcssComponents\View\Components;

use Closure;
use Fsteltenkamp\TwcssComponents\Support\Shades;
use Fsteltenkamp\TwcssComponents\View\Component;
use Illuminate\Contracts\View\View;

/**
 * A collapsible tree of nested values: configuration, variables in dot notation, a JSON
 * document. Rows render on the client from one flat node list, so only open branches cost
 * DOM; an optional search keeps matching rows and their parents, and leaves can be copied.
 */
class Tree extends Component
{
    public string $classList;
    public string $rowClasses;
    public string $hitClasses;
    public string $labelClasses;
    public string $valueClasses;
    public string $hintClasses;

    /** @var list<array{i: string, d: int, l: string, v: ?string, h: string, c: string, n: int, t: string}> */
    public array $nodes = [];

    /**
     * @param  array  $items  nodes: `label`, `value`, `hint`, `copy` (text copied for the row), `children`
     * @param  array  $data  a nested array instead of `items`: keys become labels, scalars values
     * @param  bool  $dotted  split the keys of `data` at dots (`a.b.c` => a → b → c)
     * @param  string  $copyPrefix  with `data`: text before the full path that a leaf copies, e.g. `${`
     * @param  string  $copySuffix  with `data`: text after the path, e.g. `}`
     * @param  int  $expand  number of levels open at first
     * @param  int  $limit  most rows shown at once (a search narrows the rest)
     * @param  string  $maxHeight  CSS max height before the rows scroll, e.g. 28rem
     */
    public function __construct(
        public array $items = [],
        public array $data = [],
        public bool $dotted = false,
        public string $copyPrefix = '',
        public string $copySuffix = '',
        public bool $copy = true,
        public bool $search = false,
        public string $searchPlaceholder = '',
        public string $empty = '',
        public int $expand = 0,
        public int $limit = 500,
        public string $maxHeight = '',
        public string $color = 'base',
    ) {
        $rowMap = [
            'slate'     => 'hover:bg-slate-50 focus-within:bg-slate-50 dark:hover:bg-slate-900/40 dark:focus-within:bg-slate-900/40',
            'gray'      => 'hover:bg-gray-50 focus-within:bg-gray-50 dark:hover:bg-gray-900/40 dark:focus-within:bg-gray-900/40',
            'zinc'      => 'hover:bg-zinc-50 focus-within:bg-zinc-50 dark:hover:bg-zinc-900/40 dark:focus-within:bg-zinc-900/40',
            'neutral'   => 'hover:bg-neutral-50 focus-within:bg-neutral-50 dark:hover:bg-neutral-900/40 dark:focus-within:bg-neutral-900/40',
            'stone'     => 'hover:bg-stone-50 focus-within:bg-stone-50 dark:hover:bg-stone-900/40 dark:focus-within:bg-stone-900/40',
            'red'       => 'hover:bg-red-50 focus-within:bg-red-50 dark:hover:bg-red-900/40 dark:focus-within:bg-red-900/40',
            'orange'    => 'hover:bg-orange-50 focus-within:bg-orange-50 dark:hover:bg-orange-900/40 dark:focus-within:bg-orange-900/40',
            'amber'     => 'hover:bg-amber-50 focus-within:bg-amber-50 dark:hover:bg-amber-900/40 dark:focus-within:bg-amber-900/40',
            'yellow'    => 'hover:bg-yellow-50 focus-within:bg-yellow-50 dark:hover:bg-yellow-900/40 dark:focus-within:bg-yellow-900/40',
            'lime'      => 'hover:bg-lime-50 focus-within:bg-lime-50 dark:hover:bg-lime-900/40 dark:focus-within:bg-lime-900/40',
            'green'     => 'hover:bg-green-50 focus-within:bg-green-50 dark:hover:bg-green-900/40 dark:focus-within:bg-green-900/40',
            'emerald'   => 'hover:bg-emerald-50 focus-within:bg-emerald-50 dark:hover:bg-emerald-900/40 dark:focus-within:bg-emerald-900/40',
            'teal'      => 'hover:bg-teal-50 focus-within:bg-teal-50 dark:hover:bg-teal-900/40 dark:focus-within:bg-teal-900/40',
            'cyan'      => 'hover:bg-cyan-50 focus-within:bg-cyan-50 dark:hover:bg-cyan-900/40 dark:focus-within:bg-cyan-900/40',
            'sky'       => 'hover:bg-sky-50 focus-within:bg-sky-50 dark:hover:bg-sky-900/40 dark:focus-within:bg-sky-900/40',
            'blue'      => 'hover:bg-blue-50 focus-within:bg-blue-50 dark:hover:bg-blue-900/40 dark:focus-within:bg-blue-900/40',
            'indigo'    => 'hover:bg-indigo-50 focus-within:bg-indigo-50 dark:hover:bg-indigo-900/40 dark:focus-within:bg-indigo-900/40',
            'violet'    => 'hover:bg-violet-50 focus-within:bg-violet-50 dark:hover:bg-violet-900/40 dark:focus-within:bg-violet-900/40',
            'purple'    => 'hover:bg-purple-50 focus-within:bg-purple-50 dark:hover:bg-purple-900/40 dark:focus-within:bg-purple-900/40',
            'fuchsia'   => 'hover:bg-fuchsia-50 focus-within:bg-fuchsia-50 dark:hover:bg-fuchsia-900/40 dark:focus-within:bg-fuchsia-900/40',
            'pink'      => 'hover:bg-pink-50 focus-within:bg-pink-50 dark:hover:bg-pink-900/40 dark:focus-within:bg-pink-900/40',
            'rose'      => 'hover:bg-rose-50 focus-within:bg-rose-50 dark:hover:bg-rose-900/40 dark:focus-within:bg-rose-900/40',
            'taupe'     => 'hover:bg-taupe-50 focus-within:bg-taupe-50 dark:hover:bg-taupe-900/40 dark:focus-within:bg-taupe-900/40',
            'mauve'     => 'hover:bg-mauve-50 focus-within:bg-mauve-50 dark:hover:bg-mauve-900/40 dark:focus-within:bg-mauve-900/40',
            'mist'      => 'hover:bg-mist-50 focus-within:bg-mist-50 dark:hover:bg-mist-900/40 dark:focus-within:bg-mist-900/40',
            'olive'     => 'hover:bg-olive-50 focus-within:bg-olive-50 dark:hover:bg-olive-900/40 dark:focus-within:bg-olive-900/40',
            'primary'   => 'hover:bg-primary-50 focus-within:bg-primary-50 dark:hover:bg-primary-900/40 dark:focus-within:bg-primary-900/40',
            'secondary' => 'hover:bg-secondary-50 focus-within:bg-secondary-50 dark:hover:bg-secondary-900/40 dark:focus-within:bg-secondary-900/40',
            'accent'    => 'hover:bg-accent-50 focus-within:bg-accent-50 dark:hover:bg-accent-900/40 dark:focus-within:bg-accent-900/40',
            'base'      => 'hover:bg-base-50 focus-within:bg-base-50 dark:hover:bg-base-900/40 dark:focus-within:bg-base-900/40',
            'info'      => 'hover:bg-info-50 focus-within:bg-info-50 dark:hover:bg-info-900/40 dark:focus-within:bg-info-900/40',
            'success'   => 'hover:bg-success-50 focus-within:bg-success-50 dark:hover:bg-success-900/40 dark:focus-within:bg-success-900/40',
            'warning'   => 'hover:bg-warning-50 focus-within:bg-warning-50 dark:hover:bg-warning-900/40 dark:focus-within:bg-warning-900/40',
            'danger'    => 'hover:bg-danger-50 focus-within:bg-danger-50 dark:hover:bg-danger-900/40 dark:focus-within:bg-danger-900/40',
        ];

        $hitMap = [
            'slate'     => 'bg-slate-100 text-slate-900 dark:bg-slate-800 dark:text-slate-100',
            'gray'      => 'bg-gray-100 text-gray-900 dark:bg-gray-800 dark:text-gray-100',
            'zinc'      => 'bg-zinc-100 text-zinc-900 dark:bg-zinc-800 dark:text-zinc-100',
            'neutral'   => 'bg-neutral-100 text-neutral-900 dark:bg-neutral-800 dark:text-neutral-100',
            'stone'     => 'bg-stone-100 text-stone-900 dark:bg-stone-800 dark:text-stone-100',
            'red'       => 'bg-red-100 text-red-900 dark:bg-red-800 dark:text-red-100',
            'orange'    => 'bg-orange-100 text-orange-900 dark:bg-orange-800 dark:text-orange-100',
            'amber'     => 'bg-amber-100 text-amber-900 dark:bg-amber-800 dark:text-amber-100',
            'yellow'    => 'bg-yellow-100 text-yellow-900 dark:bg-yellow-800 dark:text-yellow-100',
            'lime'      => 'bg-lime-100 text-lime-900 dark:bg-lime-800 dark:text-lime-100',
            'green'     => 'bg-green-100 text-green-900 dark:bg-green-800 dark:text-green-100',
            'emerald'   => 'bg-emerald-100 text-emerald-900 dark:bg-emerald-800 dark:text-emerald-100',
            'teal'      => 'bg-teal-100 text-teal-900 dark:bg-teal-800 dark:text-teal-100',
            'cyan'      => 'bg-cyan-100 text-cyan-900 dark:bg-cyan-800 dark:text-cyan-100',
            'sky'       => 'bg-sky-100 text-sky-900 dark:bg-sky-800 dark:text-sky-100',
            'blue'      => 'bg-blue-100 text-blue-900 dark:bg-blue-800 dark:text-blue-100',
            'indigo'    => 'bg-indigo-100 text-indigo-900 dark:bg-indigo-800 dark:text-indigo-100',
            'violet'    => 'bg-violet-100 text-violet-900 dark:bg-violet-800 dark:text-violet-100',
            'purple'    => 'bg-purple-100 text-purple-900 dark:bg-purple-800 dark:text-purple-100',
            'fuchsia'   => 'bg-fuchsia-100 text-fuchsia-900 dark:bg-fuchsia-800 dark:text-fuchsia-100',
            'pink'      => 'bg-pink-100 text-pink-900 dark:bg-pink-800 dark:text-pink-100',
            'rose'      => 'bg-rose-100 text-rose-900 dark:bg-rose-800 dark:text-rose-100',
            'taupe'     => 'bg-taupe-100 text-taupe-900 dark:bg-taupe-800 dark:text-taupe-100',
            'mauve'     => 'bg-mauve-100 text-mauve-900 dark:bg-mauve-800 dark:text-mauve-100',
            'mist'      => 'bg-mist-100 text-mist-900 dark:bg-mist-800 dark:text-mist-100',
            'olive'     => 'bg-olive-100 text-olive-900 dark:bg-olive-800 dark:text-olive-100',
            'primary'   => 'bg-primary-100 text-primary-900 dark:bg-primary-800 dark:text-primary-100',
            'secondary' => 'bg-secondary-100 text-secondary-900 dark:bg-secondary-800 dark:text-secondary-100',
            'accent'    => 'bg-accent-100 text-accent-900 dark:bg-accent-800 dark:text-accent-100',
            'base'      => 'bg-base-100 text-base-900 dark:bg-base-800 dark:text-base-100',
            'info'      => 'bg-info-100 text-info-900 dark:bg-info-800 dark:text-info-100',
            'success'   => 'bg-success-100 text-success-900 dark:bg-success-800 dark:text-success-100',
            'warning'   => 'bg-warning-100 text-warning-900 dark:bg-warning-800 dark:text-warning-100',
            'danger'    => 'bg-danger-100 text-danger-900 dark:bg-danger-800 dark:text-danger-100',
        ];

        $this->classList = 'space-y-2 text-sm';
        $this->rowClasses = trim('flex min-w-0 items-center gap-1.5 rounded px-1 py-0.5 '.($rowMap[$color] ?? $rowMap['base']));
        $this->hitClasses = $hitMap[$color] ?? $hitMap['base'];
        $this->labelClasses = 'shrink-0 font-mono text-xs '.Shades::primary($color);
        $this->valueClasses = 'min-w-0 truncate font-mono text-xs '.Shades::secondary($color);
        $this->hintClasses = 'min-w-0 truncate text-xs '.Shades::tertiary($color);

        $tree = $items !== [] ? $items : self::fromData($dotted ? self::undot($data) : $data, $copyPrefix, $copySuffix);
        $this->flatten($tree, '', 0);
    }

    /** Splits dotted keys into nested arrays; a key that is both a value and a branch keeps the value as `''`. */
    public static function undot(array $data): array
    {
        $tree = [];
        foreach ($data as $key => $value) {
            $ref = &$tree;
            $parts = explode('.', (string) $key);
            $last = array_pop($parts);
            foreach ($parts as $part) {
                if (! isset($ref[$part]) || ! is_array($ref[$part])) {
                    $ref[$part] = isset($ref[$part]) ? ['' => $ref[$part]] : [];
                }
                $ref = &$ref[$part];
            }
            if (is_array($value)) {
                $ref[$last] = array_merge(is_array($ref[$last] ?? null) ? $ref[$last] : [], $value);
            } elseif (isset($ref[$last]) && is_array($ref[$last])) {
                $ref[$last][''] = $value;
            } else {
                $ref[$last] = $value;
            }
            unset($ref);
        }

        return $tree;
    }

    /** Nested data to nodes; a leaf copies prefix + full path + suffix. */
    public static function fromData(array $data, string $copyPrefix = '', string $copySuffix = '', string $path = ''): array
    {
        $nodes = [];
        foreach ($data as $key => $value) {
            $full = $key === '' ? $path : ($path === '' ? (string) $key : $path.'.'.$key);
            if (is_array($value)) {
                $nodes[] = ['label' => (string) $key, 'children' => self::fromData($value, $copyPrefix, $copySuffix, $full)];
            } else {
                $nodes[] = [
                    'label' => $key === '' ? '·' : (string) $key,
                    'value' => is_bool($value) ? ($value ? 'true' : 'false') : (string) $value,
                    'copy' => $copyPrefix.$full.$copySuffix,
                ];
            }
        }

        return $nodes;
    }

    private function flatten(array $nodes, string $parent, int $depth): void
    {
        foreach (array_values($nodes) as $index => $node) {
            $id = $parent === '' ? (string) $index : $parent.'.'.$index;
            $children = $node['children'] ?? [];
            $value = $node['value'] ?? null;
            $this->nodes[] = [
                'i' => $id,
                'd' => $depth,
                'l' => (string) ($node['label'] ?? ''),
                'v' => $value === null ? null : (string) $value,
                'h' => (string) ($node['hint'] ?? ''),
                'c' => (string) ($node['copy'] ?? ''),
                'n' => count($children),
                't' => mb_strtolower(implode(' ', array_filter([$node['label'] ?? '', $node['copy'] ?? '', $value, $node['hint'] ?? ''], fn ($part) => $part !== null && $part !== ''))),
            ];
            if ($children !== []) {
                $this->flatten($children, $id, $depth + 1);
            }
        }
    }

    public function render(): View|Closure|string
    {
        return view('fltc::components.tree');
    }
}
