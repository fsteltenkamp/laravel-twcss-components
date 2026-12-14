<?php

use Fsteltenkamp\TwcssComponents\View\Component;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Str;
use Illuminate\Support\ViewErrorBag;

/**
 * Neutral hook classes (src/View/Component.php) are what skin stylesheets such as
 * resources/css/skin-effects.css target. Every component must carry them, so this
 * renders each class-backed component and looks for fltc-<tag> and fltc-color-<theme>.
 */
function classBackedComponents(): array
{
    $root = realpath(__DIR__.'/../src/View/Components');
    $components = [];

    foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root)) as $file) {
        if ($file->getExtension() !== 'php') {
            continue;
        }

        $path = Str::of($file->getRealPath())->after($root.'/')->beforeLast('.php');
        $class = 'Fsteltenkamp\\TwcssComponents\\View\\Components\\'.$path->replace('/', '\\');

        if (! (new ReflectionClass($class))->isAbstract()) {
            $tag = $path->explode('/')->map(fn ($part) => Str::kebab($part))->implode('.');
            $components[$tag] = [$tag, $class];
        }
    }

    ksort($components);

    return $components;
}

beforeEach(fn () => View::share('errors', new ViewErrorBag));

it('extends the hook-class base component', function (string $tag, string $class) {
    expect(is_subclass_of($class, Component::class))->toBeTrue("{$class} should extend ".Component::class);
})->with(classBackedComponents());

it('renders its hook classes', function (string $tag, string $class) {
    // Content some components require to render at all. The dropdowns get only their
    // trigger: bare text after a named slot leaves an output buffer open under
    // Blade::render (any component does it, card too), which marks the test risky.
    $content = [
        'nav.navbar.dropdown' => '<x-slot:trigger>Menu</x-slot:trigger>',
        'dropdown' => '<x-slot:trigger>Menu</x-slot:trigger>',
        'progress' => '',
        'sparkline' => '',
        'infocard' => '<x-slot:trigger>Ada</x-slot:trigger>',
    ];

    $html = Blade::render("<x-fltc::{$tag} color=\"rose\">".($content[$tag] ?? 'x')."</x-fltc::{$tag}>");

    expect($html)->toContain($class::hookName());

    // The hooks put a class into every attribute bag, so a view that renders the bag
    // next to its own class="..." emits two class attributes; browsers drop the second.
    preg_match_all('/<[a-z][^>]*>/s', $html, $tags);
    foreach ($tags[0] as $element) {
        expect(preg_match_all('/\sclass=/', $element))->toBeLessThan(2, "duplicate class attribute: {$element}");
    }

    // Any component that takes a theme must hook it; a constructor that reads $theme
    // without storing it (Body, Container\Box once did) leaves the skin rules unmatched.
    $constructor = (new ReflectionClass($class))->getConstructor();
    $takesTheme = $constructor && collect($constructor->getParameters())->contains(fn ($p) => $p->getName() === 'theme');

    if ($takesTheme || property_exists($class, 'theme')) {
        expect($html)->toContain('fltc-color-rose');
    }
})->with(classBackedComponents());

it('names hooks after the component tag', function () {
    expect(\Fsteltenkamp\TwcssComponents\View\Components\Nav\Navbar\Link::hookName())->toBe('fltc-nav-navbar-link')
        ->and(\Fsteltenkamp\TwcssComponents\View\Components\Form\Container\Auth\TwoColLeft::hookName())->toBe('fltc-form-container-auth-two-col-left');
});

it('keeps host classes next to the hooks', function () {
    $html = Blade::render('<x-fltc::badge color="primary" class="ml-2" id="b">x</x-fltc::badge>');

    expect($html)
        ->toMatch('/class="[^"]*\bml-2\b[^"]*"/')
        ->toContain('fltc-badge')
        ->toContain('fltc-color-primary')
        ->toContain('id="b"');
});

it('puts hooks on the anonymous components and teleported parts', function () {
    expect(Blade::render('<x-fltc::heading>x</x-fltc::heading>'))->toContain('fltc-heading')
        ->and(Blade::render('<x-fltc::subheading>x</x-fltc::subheading>'))->toContain('fltc-subheading')
        ->and(Blade::render('<x-fltc::separator />'))->toContain('fltc-separator')
        ->and(Blade::render('<x-fltc::modal name="m">x</x-fltc::modal>'))->toContain('fltc-modal')->toContain('fltc-modal-panel')
        ->and(Blade::render('<x-fltc::form.otp color="rose" />'))->toContain('fltc-form-otp')->toContain('fltc-color-rose')
        ->and(Blade::render('<x-fltc::drawer label="Wiki" color="rose">x</x-fltc::drawer>'))->toMatch('/fltc-drawer-tab[^"]*fltc-color-rose/')
        ->and(Blade::render('<x-fltc::tooltip text="t" color="rose">x</x-fltc::tooltip>'))->toMatch('/fltc-tooltip-bubble[^"]*fltc-color-rose/');
});

it('renders the glitch heading with its text for the effect layers', function () {
    $html = Blade::render('<x-fltc::heading glitch>SYSTEM ONLINE</x-fltc::heading>');

    expect($html)->toContain('fltc-glitch')->toContain('data-text="SYSTEM ONLINE"');
    expect(Blade::render('<x-fltc::heading>SYSTEM ONLINE</x-fltc::heading>'))->not->toContain('data-text');
});

it('ships every font the skin stylesheet references, with its licence', function () {
    $css = file_get_contents(__DIR__.'/../resources/css/skin-effects.css');
    preg_match_all("/url\\('\\.\\.\\/fonts\\/([^']+)'\\)/", $css, $m);

    expect($m[1])->not->toBeEmpty();

    foreach ($m[1] as $font) {
        expect(__DIR__.'/../resources/fonts/'.$font)->toBeFile();
    }

    foreach (['orbitron', 'share-tech-mono', 'vt323', 'cinzel', 'eb-garamond', 'grenze-gotisch'] as $family) {
        expect(__DIR__."/../resources/fonts/licenses/{$family}.txt")->toBeFile();
    }
});

it('puts part hooks on tables, checklists, steppers and the dark-mode toggle', function () {
    expect(Blade::render('<x-fltc::table color="rose" floating><x-fltc::table.row><x-fltc::table.cell>x</x-fltc::table.cell></x-fltc::table.row></x-fltc::table>'))
        ->toMatch('/class="fltc-table-scroll fltc-color-rose\s+fltc-table-floating/')
        ->and(Blade::render('<x-fltc::form.checklist :items="[[\'label\' => \'a\', \'status\' => \'pending\']]" showProgress />'))
        ->toContain('fltc-form-checklist-list')->toContain('fltc-form-checklist-row')->toContain('fltc-form-checklist-track')
        ->and(Blade::render('<x-fltc::nav.stepper :steps="[[\'label\' => \'a\'], [\'label\' => \'b\']]" :stepIndex="1" />'))
        ->toContain('fltc-nav-stepper-panel')
        ->and(Blade::render('<x-fltc::darkmode.toggle />'))
        ->toContain('fltc-darkmode-toggle-group')->toContain('fltc-darkmode-toggle-option');
});

it('renders native input parts for a dark background in dark mode', function () {
    expect(Blade::render('<x-fltc::form.input.datetime label="x" />'))->toContain('dark:[color-scheme:dark]')
        ->and(Blade::render('<x-fltc::form.textarea label="x" />'))->toContain('dark:[color-scheme:dark]');
});

it('hooks the theme that navbar and sidebar children inherit', function () {
    $navbar = Blade::render(<<<'BLADE'
        <x-fltc::nav.navbar color="rose">
            <x-slot:left>
                <x-fltc::nav.navbar.dropdown><x-slot:trigger>Menu</x-slot:trigger><x-fltc::nav.navbar.dropdown.link href="#">a</x-fltc::nav.navbar.dropdown.link></x-fltc::nav.navbar.dropdown>
            </x-slot:left>
        </x-fltc::nav.navbar>
        BLADE);

    expect($navbar)
        ->toMatch('/class="[^"]*fltc-nav-navbar-dropdown fltc-color-rose/')
        ->toMatch('/class="[^"]*fltc-nav-navbar-dropdown-link fltc-color-rose/');

    $sidebar = Blade::render(<<<'BLADE'
        <x-fltc::nav.sidebar color="rose">
            <x-slot:footer>
                <x-fltc::nav.sidebar.profile name="Ada"><x-fltc::nav.sidebar.link href="#">Account</x-fltc::nav.sidebar.link></x-fltc::nav.sidebar.profile>
            </x-slot:footer>
        </x-fltc::nav.sidebar>
        BLADE);

    expect($sidebar)
        ->toMatch('/class="[^"]*fltc-nav-sidebar-profile fltc-color-rose/')
        ->toContain('fltc-nav-sidebar-profile-trigger')
        ->toContain('fltc-nav-sidebar-profile-avatar')
        ->toContain('fltc-nav-sidebar-profile-menu');
});

/*
 * Every component either gets skin effects or is listed here on purpose: a new
 * component that skin-effects.css never mentions would look plain under neon.
 * These are structural parts styled through their parent, or layout wrappers.
 */
const UNSKINNED_COMPONENTS = [
    'accordion.item', 'array-to-table', 'body', 'card.body', 'card.footer', 'card.rows',
    'container.page', 'form.container.auth.simple', 'form.container.auth.two-col-left',
    'form.container.auth.two-col-right', 'nav.breadcrumbs.item', 'nav.link',
    'nav.navbar.dropdown.link', 'nav.navbar.dropdown.postlink', 'nav.navbar.item',
    'nav.navbar.toggle', 'nav.sidebar.footer', 'table.foot', 'tabs.panel', 'text',
    'toast.container', 'theme.picker', 'badge.cloud', 'data-table', 'toast.on', 'tree',
];

it('styles every component in the skin effects stylesheet', function (string $tag, string $class) {
    $css = file_get_contents(__DIR__.'/../resources/css/skin-effects.css');
    // Components whose effects target the part that carries their look.
    $hook = ['table' => 'fltc-table-scroll', 'tooltip' => 'fltc-tooltip-bubble', 'modal' => 'fltc-modal-panel', 'lightbox' => 'fltc-lightbox-overlay'][$tag] ?? $class::hookName();
    $styled = preg_match('/\.'.preg_quote($hook, '/').'(?![\w-])/', $css) === 1;

    expect($styled || in_array($tag, UNSKINNED_COMPONENTS, true))
        ->toBeTrue("{$class::hookName()} has no rules in skin-effects.css; style it or add '{$tag}' to UNSKINNED_COMPONENTS");
})->with(classBackedComponents());

it('styles the part hooks of the newer components', function () {
    $css = file_get_contents(__DIR__.'/../resources/css/skin-effects.css');

    foreach (['fltc-dropdown-menu', 'fltc-dropdown-item', 'fltc-tabs-list', 'fltc-tabs-tab', 'fltc-nav-pagination-summary', 'fltc-form-radio-label', 'fltc-form-radio-group-legend', 'fltc-form-input-number', 'fltc-form-input-date', 'fltc-form-input-time', 'fltc-form-input-file', 'fltc-spinner'] as $hook) {
        expect($css)->toMatch('/\.'.$hook.'(?![\w-])/', "{$hook} is not styled");
    }

    expect(Blade::render('<x-fltc::form.radio.group label="L"><x-fltc::form.radio value="a" label="A" /></x-fltc::form.radio.group>'))
        ->toContain('fltc-form-radio-group-legend')->toContain('fltc-form-radio-label');
});

it('puts the theme hook on the body and the box so skin effects apply', function () {
    expect(Blade::render('<x-fltc::body color="neon">x</x-fltc::body>'))->toMatch('/<body class="[^"]*fltc-body fltc-color-neon/')
        ->and(Blade::render('<x-fltc::container.box color="primary">x</x-fltc::container.box>'))->toContain('fltc-container-box fltc-color-primary');
});

it('takes the look only from data-skin and draws in every colour', function () {
    $css = file_get_contents(__DIR__.'/../resources/css/skin-effects.css');

    // Only data-skin switches a look on: no colour or theme hook selects one.
    $looks = preg_replace('#/\* =+ COLOURS =+ \*/.*?/\* =+ PAGE =+ \*/#s', '', $css);
    expect($looks)->not->toBe($css);
    expect($looks)
        ->not->toMatch('/\.fltc-color-(neon|parchment|gothic)(?![\w-])/')
        ->not->toContain('fltc-theme-')
        ->not->toContain('data-skin-shape')
        ->not->toContain('data-theme')
        ->toContain('[data-skin="neon"] [class*="fltc-color-"]');

    // Every colour (palettes and roles) sets the roles the skins draw in, light and dark.
    foreach ([...PALETTES, ...ROLES] as $color) {
        expect(substr_count($css, ".fltc-color-{$color},\n"))->toBe(2, "{$color} needs light and dark colour roles");
    }
});

/**
 * Hooks named in rules scoped to one skin (not the rules every skin shares), per skin.
 *
 * @return array<string, array<string, true>>
 */
function skinScopedHooks(): array
{
    static $hooks = null;

    if ($hooks !== null) {
        return $hooks;
    }

    $css = preg_replace('#/\*.*?\*/#s', '', file_get_contents(__DIR__.'/../resources/css/skin-effects.css'));
    preg_match_all('/([^{}]+)\{[^{}]*\}/', $css, $rules);
    $hooks = array_fill_keys(SKINS, []);

    foreach ($rules[1] as $selector) {
        $skins = array_values(array_filter(SKINS, fn ($skin) => str_contains($selector, "[data-skin=\"{$skin}\"]")));

        if (count($skins) === 1 && preg_match_all('/\.(fltc-[a-z0-9-]+)/', $selector, $m)) {
            $hooks[$skins[0]] += array_fill_keys($m[1], true);
        }
    }

    return $hooks;
}

/*
 * Each skin draws every component its own way: beyond the shared rules (fonts,
 * rounding, glow), a component needs rules scoped to each skin, or it looks the same
 * in all of them. Wrappers styled through the components inside them are listed here.
 */
const SKINNED_THROUGH_CHILDREN = ['darkmode.toggle'];

it('styles every component in each skin', function (string $tag, string $class) {
    if (in_array($tag, [...UNSKINNED_COMPONENTS, ...SKINNED_THROUGH_CHILDREN], true)) {
        expect(true)->toBeTrue();

        return;
    }

    $hook = ['table' => 'fltc-table-scroll', 'tooltip' => 'fltc-tooltip-bubble', 'modal' => 'fltc-modal-panel', 'lightbox' => 'fltc-lightbox-overlay'][$tag] ?? $class::hookName();

    foreach (SKINS as $skin) {
        expect(isset(skinScopedHooks()[$skin][$hook]))
            ->toBeTrue("{$hook} has no rules of its own for the {$skin} skin");
    }
})->with(classBackedComponents());

it('hooks the toasts dispatched at runtime and their parts', function () {
    $container = Blade::render('<x-fltc::toast.container />');

    expect($container)
        ->toContain("'fltc-toast fltc-toast-' + toast.variant + ' fltc-color-' + color")
        ->toContain("'fltc-toast-icon'")->toContain("'fltc-toast-close'")->toContain("'fltc-toast-message'")
        ->toContain('fltc-toast-title');

    expect(Blade::render('<x-fltc::toast color="success" variant="card" title="Saved" message="All good" icon="check" />'))
        ->toMatch('/class="[^"]*fltc-toast-card[^"]*"/')
        ->toContain('fltc-color-success')
        ->toContain('fltc-toast-title')->toContain('fltc-toast-message')->toContain('fltc-toast-icon')->toContain('fltc-toast-close');
});

it('hooks the breadcrumb parts', function () {
    $html = Blade::render('<x-fltc::nav.breadcrumbs :crumbs="[[\'label\' => \'Home\', \'href\' => \'/\'], [\'label\' => \'Here\']]" />');

    expect($html)->toContain('fltc-nav-breadcrumbs-crumb')->toContain('fltc-nav-breadcrumbs-separator');
});

it('uses label fonts that suit each skin', function () {
    $css = file_get_contents(__DIR__.'/../resources/css/skin-effects.css');

    // The technical faces belong to the neon skin only.
    foreach (['parchment', 'gothic'] as $skin) {
        preg_match('/\[data-skin="'.$skin.'"\] \{(.*?)\}/s', $css, $m);
        expect($m[1])->not->toContain('Share Tech Mono')->not->toContain('VT323')->not->toContain('Orbitron');
    }
});
