<?php

use Illuminate\Support\Facades\Blade;

/**
 * End-to-end smoke tests: render a handful of <x-fltc::…> tags and verify
 * the full pipeline (Blade tag → component namespace → PHP class → view)
 * resolves. If the handle or namespace registration breaks, every one of
 * these fails.
 */
it('renders the alert component via the fltc Blade handle', function () {
    $html = Blade::render('<x-fltc::alert>hello</x-fltc::alert>');

    expect($html)->toContain('hello');
});

it('renders the badge component via the fltc Blade handle', function () {
    $html = Blade::render('<x-fltc::badge>NEW</x-fltc::badge>');

    expect($html)->toContain('NEW');
});

it('renders the button component via the fltc Blade handle', function () {
    $html = Blade::render('<x-fltc::button>Click me</x-fltc::button>');

    expect($html)
        ->toContain('Click me')
        ->toContain('<button');
});

it('renders the icon component with the regular (base "ph") weight by default', function () {
    $html = Blade::render('<x-fltc::icon name="user" />');

    expect($html)
        ->toContain('<i')
        ->toContain('ph ph-user')
        ->not->toContain('ph-fill')
        ->toContain('aria-hidden="true"');
});

it('renders the solid (fill) weight when explicitly requested', function () {
    $html = Blade::render('<x-fltc::icon name="user" variant="solid" />');

    expect($html)->toContain('ph-fill')->toContain('ph-user');
});

it('applies icon modifiers: variant, color, size, spacing and alignment', function () {
    $html = Blade::render('<x-fltc::icon name="user" variant="bold" color="red" size="lg" before="2" after="3" align="middle" />');

    expect($html)
        ->toContain('ph-bold')
        ->toContain('ph-user')
        ->toContain('text-red-500')
        ->toContain('dark:text-red-400')
        ->toContain('text-lg')
        ->toContain('ms-2')
        ->toContain('me-3')
        ->toContain('align-middle');
});

it('renders a full icon class string verbatim without doubling the prefix', function () {
    $html = Blade::render('<x-fltc::icon name="ph ph-gauge" class="shrink-0" />');

    expect($html)
        ->toContain('ph ph-gauge')
        ->toContain('shrink-0')
        ->not->toContain('ph-fill');
});

it('renders a button with an icon before its label', function () {
    $html = Blade::render('<x-fltc::button icon="floppy-disk">Save</x-fltc::button>');

    expect($html)
        ->toContain('Save')
        ->toContain('ph-floppy-disk')
        ->toContain('me-2');
});

it('renders the buttongroup component via the fltc Blade handle', function () {
    $html = Blade::render('<x-fltc::buttongroup>inner</x-fltc::buttongroup>');

    expect($html)->toContain('inner');
});

it('renders the tooltip component via the fltc Blade handle', function () {
    $html = Blade::render('<x-fltc::tooltip text="hi">child</x-fltc::tooltip>');

    expect($html)->toContain('child');
});

it('renders the counter component via the fltc Blade handle', function () {
    $html = Blade::render('<x-fltc::counter title="Users" count="42" description="active this week" icon="ph ph-users" />');

    expect($html)
        ->toContain('Users')
        ->toContain('42')
        ->toContain('active this week')
        ->toContain('ph ph-users');
});

it('renders the counter component as a link when link is set', function () {
    $html = Blade::render('<x-fltc::counter title="Users" count="42" link="/dashboard/users" navigate />');

    expect($html)
        ->toContain('<a')
        ->toContain('href="/dashboard/users"')
        ->toContain('wire:navigate')
        ->toContain('cursor-pointer');
});

it('renders the default table variant with collapsed borders', function () {
    $html = Blade::render(<<<'BLADE'
        <x-fltc::table>
            <x-fltc::table.row><x-fltc::table.cell>Apple</x-fltc::table.cell></x-fltc::table.row>
        </x-fltc::table>
    BLADE);

    expect($html)
        ->toContain('Apple')
        ->not->toContain('border-separate');
});

it('renders the floating table variant as separated rounded pills', function () {
    $html = Blade::render(<<<'BLADE'
        <x-fltc::table floating color="gray">
            <x-fltc::table.row><x-fltc::table.cell>Apple</x-fltc::table.cell></x-fltc::table.row>
        </x-fltc::table>
    BLADE);

    expect($html)
        ->toContain('Apple')
        ->toContain('border-separate')
        ->toContain('border-spacing-y-3')
        // pill surface, border and shadow re-targeted onto every row cell (td and th,
        // so the head row matches), with rounded outer corners. `&` and `>` are
        // HTML-escaped inside the attribute, so match the escaped form.
        ->toContain('[&amp;&gt;*]:bg-gray-100/90')
        ->toContain('[&amp;&gt;*]:border-gray-200')
        ->toContain('[&amp;&gt;*]:border-y')
        ->toContain('[&amp;&gt;*]:shadow-sm')
        ->toContain('[&amp;&gt;*:first-child]:rounded-l-lg')
        ->toContain('[&amp;&gt;*:last-child]:rounded-r-lg');
});

it('renders the sidebar with nav links, a collapsible group and a footer', function () {
    $html = Blade::render(<<<'BLADE'
        <x-fltc::nav.sidebar color="indigo">
            <x-fltc::nav.sidebar.link href="/dashboard" icon="ph ph-gauge">Dashboard</x-fltc::nav.sidebar.link>

            <x-fltc::nav.sidebar.group label="Settings" icon="ph ph-gear">
                <x-fltc::nav.sidebar.link href="/settings/profile">Profile</x-fltc::nav.sidebar.link>
            </x-fltc::nav.sidebar.group>

            <x-slot:footer>
                <x-fltc::nav.sidebar.footer>
                    <x-fltc::nav.sidebar.profile name="Ada Lovelace" email="ada@example.com">
                        <x-fltc::nav.sidebar.link href="/logout">Sign out</x-fltc::nav.sidebar.link>
                    </x-fltc::nav.sidebar.profile>
                </x-fltc::nav.sidebar.footer>
            </x-slot:footer>
        </x-fltc::nav.sidebar>
    BLADE);

    expect($html)
        ->toContain('<aside')
        ->toContain('h-screen')
        ->toContain('Dashboard')
        ->toContain('Profile')
        // collapsible group wiring
        ->toContain('data-sidebar-group')
        ->toContain('data-sidebar-group-key="settings"')
        ->toContain('data-sidebar-group-trigger')
        // profile menu + derived initials
        ->toContain('data-sidebar-profile')
        ->toContain('Ada Lovelace')
        ->toContain('AL')
        ->toContain('Sign out');
});

it('makes the sidebar a collapsible off-canvas drawer by default', function () {
    $html = Blade::render('<x-fltc::nav.sidebar name="main">links</x-fltc::nav.sidebar>');

    expect($html)
        // mobile drawer positioning + the always-visible desktop override
        ->toContain('max-lg:fixed')
        ->toContain('max-lg:-translate-x-full')
        ->toContain('lg:translate-x-0')
        // Alpine wiring + the named-target event hooks
        ->toContain('x-data')
        ->toContain('fltc-sidebar-toggle.window')
        ->toContain('main')
        ->toContain('x-teleport="body"');
});

it('opts a sidebar out of the mobile drawer with collapsible=false', function () {
    $html = Blade::render('<x-fltc::nav.sidebar :collapsible="false">links</x-fltc::nav.sidebar>');

    expect($html)
        ->not->toContain('max-lg:fixed')
        ->not->toContain('x-data')
        ->not->toContain('fltc-sidebar-toggle');
});

it('renders the navbar toggle as a button dispatching the sidebar event', function () {
    $html = Blade::render('<x-fltc::nav.navbar.toggle target="main" />');

    expect($html)
        ->toContain('<button')
        ->toContain('lg:hidden')
        ->toContain('aria-label="Toggle navigation"')
        ->toContain('$dispatch(')
        ->toContain('fltc-sidebar-toggle')
        ->toContain('main')
        // default hamburger icon
        ->toContain('ph-list');
});

it('marks the sidebar link active when its href matches the current url', function () {
    $html = Blade::render(
        '<x-fltc::nav.sidebar.link href="/dashboard">Dashboard</x-fltc::nav.sidebar.link>',
        [],
    );

    // No active state for a non-matching path under the test request ("/").
    expect($html)->not->toContain('aria-current="page"');

    $active = Blade::render('<x-fltc::nav.sidebar.link active href="/dashboard">Dashboard</x-fltc::nav.sidebar.link>');

    expect($active)
        ->toContain('aria-current="page"')
        ->toContain('data-sidebar-active');
});

it('renders the navbar with links, an item, a dropdown and an onclick action', function () {
    $html = Blade::render(<<<'BLADE'
        <x-fltc::nav.navbar color="slate">
            <x-slot:left>
                <x-fltc::nav.navbar.link href="/dashboard">Dashboard</x-fltc::nav.navbar.link>
                <x-fltc::nav.navbar.item>Static</x-fltc::nav.navbar.item>
                <x-fltc::nav.navbar.dropdown>
                    <x-slot:trigger>Resources</x-slot:trigger>
                    <x-fltc::nav.navbar.dropdown.link href="/docs">Docs</x-fltc::nav.navbar.dropdown.link>
                </x-fltc::nav.navbar.dropdown>
            </x-slot:left>
            <x-slot:right>
                <x-fltc::nav.navbar.onclick onclick="toggle()">Action</x-fltc::nav.navbar.onclick>
            </x-slot:right>
        </x-fltc::nav.navbar>
    BLADE);

    expect($html)
        ->toContain('<nav')
        ->toContain('Dashboard')
        ->toContain('Static')
        ->toContain('Resources')
        ->toContain('Docs')
        ->toContain('data-navbar-dropdown')
        ->toContain('data-dropdown-menu')
        ->toContain('onclick="toggle()"');
});

it('renders a navbar dropdown postlink as a POST form with a CSRF field', function () {
    $html = Blade::render(<<<'BLADE'
        <x-fltc::nav.navbar.dropdown.postlink action="/logout">Sign out</x-fltc::nav.navbar.dropdown.postlink>
    BLADE);

    expect($html)
        ->toContain('Sign out')
        ->toContain('method="POST"')
        ->toContain('action="/logout"')
        ->toContain('name="_token"')
        ->toContain('<button')
        ->toContain('type="submit"');
});

it('renders a navbar postlink as a POST form with a CSRF field', function () {
    $html = Blade::render(<<<'BLADE'
        <x-fltc::nav.navbar.postlink action="/logout">Sign out</x-fltc::nav.navbar.postlink>
    BLADE);

    expect($html)
        ->toContain('Sign out')
        ->toContain('method="POST"')
        ->toContain('action="/logout"')
        ->toContain('name="_token"')
        ->toContain('<button')
        ->toContain('type="submit"');
});

it('renders a sidebar postlink as a POST form with a CSRF field', function () {
    $html = Blade::render(<<<'BLADE'
        <x-fltc::nav.sidebar.postlink action="/logout" icon="ph ph-sign-out">Sign out</x-fltc::nav.sidebar.postlink>
    BLADE);

    expect($html)
        ->toContain('Sign out')
        ->toContain('method="POST"')
        ->toContain('action="/logout"')
        ->toContain('name="_token"')
        ->toContain('<button')
        ->toContain('type="submit"');
});

it('makes the navbar sticky to the top with a top edge border', function () {
    $html = Blade::render('<x-fltc::nav.navbar color="gray" stickyTop>nav</x-fltc::nav.navbar>');

    expect($html)
        ->toContain('sticky')
        ->toContain('top-0')
        ->toContain('z-40')
        ->toContain('border-b');
});

it('uses the navbar as a footer pinned to the bottom via stickyBottom', function () {
    $html = Blade::render('<x-fltc::nav.navbar color="gray" stickyBottom>footer</x-fltc::nav.navbar>');

    expect($html)
        ->toContain('fixed')
        ->toContain('inset-x-0')
        ->toContain('bottom-0')
        ->toContain('z-40')
        // a bottom-pinned bar carries its edge border on top, not bottom
        ->toContain('border-t')
        ->not->toContain('border-b');
});

it('renders the heading component with a level-based tag', function () {
    $html = Blade::render('<x-fltc::heading level="1" size="xl">Settings</x-fltc::heading>');

    expect($html)
        ->toContain('<h1')
        ->toContain('Settings')
        ->toContain('text-xl')
        ->toContain('font-semibold');
});

it('renders the subheading component as muted copy', function () {
    $html = Blade::render('<x-fltc::subheading>Manage your account</x-fltc::subheading>');

    expect($html)
        ->toContain('Manage your account')
        ->toContain('text-zinc-500');
});

it('renders the separator component', function () {
    $html = Blade::render('<x-fltc::separator />');

    expect($html)
        ->toContain('role="separator"')
        ->toContain('border-t');

    $vertical = Blade::render('<x-fltc::separator vertical />');

    expect($vertical)->toContain('border-l');
});

it('renders the modal component with an entangled open state', function () {
    $html = Blade::render('<x-fltc::modal name="demo"><p>body</p></x-fltc::modal>');

    expect($html)
        ->toContain('x-data')
        ->toContain('open-modal.window')
        ->toContain('role="dialog"')
        ->toContain('body');
});

it('renders the otp component with the requested number of boxes', function () {
    $html = Blade::render('<x-fltc::form.otp length="4" name="code" />');

    expect($html)
        ->toContain('x-ref="box0"')
        ->toContain('x-ref="box3"')
        ->not->toContain('x-ref="box4"')
        ->toContain('type="hidden"')
        ->toContain('name="code"');
});

it('renders the checkbox as a toggle switch with on/off themes, size and icons', function () {
    $html = Blade::render('<x-fltc::form.checkbox
        variant="toggle"
        size="lg"
        color="emerald"
        colorOff="rose"
        iconChecked="ph ph-check"
        iconUnchecked="ph ph-x"
        label="Notifications" />');

    expect($html)
        ->toContain('type="checkbox"')
        ->toContain('group/toggle')
        // on-theme track tint applies only while the peer input is checked
        ->toContain('group-has-[:checked]/toggle:bg-emerald-500')
        // off-theme track tint is the resting state
        ->toContain('bg-rose-200')
        // large size knob travel
        ->toContain('h-7 w-14')
        ->toContain('group-has-[:checked]/toggle:translate-x-7')
        // both configurable icons are present and swap on state
        ->toContain('ph ph-x')
        ->toContain('ph ph-check')
        ->toContain('Notifications');
});

it('renders a static pill toast with title and dismiss button', function () {
    $html = Blade::render('<x-fltc::toast title="Saved!" color="green" variant="pill" />');

    expect($html)
        ->toContain('Saved!')
        ->toContain('rounded-full')
        ->toContain('bg-green-100')
        ->toContain('x-data')
        ->toContain('ph ph-x');
});

it('renders a static toast (default) variant with title and message', function () {
    $html = Blade::render('<x-fltc::toast title="Connection lost" color="red" message="Please try again." />');

    expect($html)
        ->toContain('Connection lost')
        ->toContain('Please try again.')
        ->toContain('bg-red-100')
        ->toContain('rounded-lg');
});

it('renders a static card toast with title and message', function () {
    $html = Blade::render('<x-fltc::toast variant="card" color="blue" title="Updated" message="Your profile has been updated." />');

    expect($html)
        ->toContain('Updated')
        ->toContain('Your profile has been updated.')
        ->toContain('rounded-xl')
        ->toContain('border-blue-200')
        ->toContain('dark:border-blue-800');
});

it('renders a static baguette toast as a wide banner', function () {
    $html = Blade::render('<x-fltc::toast variant="baguette" color="red" title="Error occurred" message="Please try again." />');

    expect($html)
        ->toContain('Error occurred')
        ->toContain('Please try again.')
        ->toContain('bg-red-100')
        ->toContain('rounded-xl')
        ->toContain('w-4/5');
});

it('renders the toast container with Alpine data and event listener wiring', function () {
    $html = Blade::render('<x-fltc::toast.container position="bottom-right" />');

    expect($html)
        ->toContain('x-data')
        ->toContain('fltc:toast')
        ->toContain('flux:toast')
        ->toContain('fixed')
        ->toContain('bottom-4')
        ->toContain('right-4')
        ->toContain('aria-live="polite"');
});

it('renders the toast container at top-left position', function () {
    $html = Blade::render('<x-fltc::toast.container position="top-left" />');

    expect($html)
        ->toContain('top-4')
        ->toContain('left-4');
});

it('passes default theme, variant and duration to the Alpine scope', function () {
    $html = Blade::render('<x-fltc::toast.container color="emerald" variant="card" :duration="6000" />');

    // @js() wraps PHP strings in single quotes for JS output.
    expect($html)
        ->toContain("'emerald'")
        ->toContain("'card'")
        ->toContain('6000');
});

it('passes the full theme map to Alpine via @js()', function () {
    $html = Blade::render('<x-fltc::toast.container />');

    // Spot-check class strings are serialised into the Alpine themeMap.
    expect($html)
        ->toContain('bg-green-100')  // all variants share pill palette
        ->toContain('bg-red-100')    // toast/baguette now use pill colors
        ->toContain('rounded-full'); // pill template in Alpine HTML
});

it('renders a right drawer with an activation tab teleported into the side rail', function () {
    $html = Blade::render(
        '<x-fltc::drawer name="wiki" title="Wiki" label="Wiki" icon="book-open" color="amber" :order="2">content</x-fltc::drawer>'
    );

    expect($html)
        ->toContain('content')
        ->toContain('data-fltc-drawer="wiki"')
        ->toContain('id="fltc-drawer-wiki"')
        ->toContain('fltcDrawer(')
        ->toContain('right-0 border-l')
        ->toContain('translate-x-full')
        ->toContain('inert')
        ->toContain('x-teleport="[data-fltc-drawer-rail=\'right\']"')
        ->toContain('data-fltc-drawer-tab="wiki"')
        ->toContain('aria-controls="fltc-drawer-wiki"')
        ->toContain('order: 2')
        ->toContain('rotate-180')
        ->toContain('ph ph-book-open')
        ->toContain('bg-amber-600')
        ->toContain('fltc-drawer-toggle.window')
        ->toContain('window.fltcDrawers')
        ->not->toContain('@assets')
        ->not->toMatch('/data-fltc-drawer-pin\s/');
});

it('renders a left drawer starting open', function () {
    $html = Blade::render('<x-fltc::drawer name="nav" side="left" label="Nav" open>x</x-fltc::drawer>');

    expect($html)
        ->toContain('left-0 border-r')
        ->toContain('x-teleport="[data-fltc-drawer-rail=\'left\']"')
        ->not->toMatch('/\\sclass="[^"]*-translate-x-full/')
        ->not->toMatch('/<aside[^>]*\sinert[\s>]/');
});

it('omits the activation tab when the drawer has no label or icon', function () {
    $html = Blade::render('<x-fltc::drawer name="quiet" title="Quiet">x</x-fltc::drawer>');

    expect($html)
        ->toContain('data-fltc-drawer="quiet"')
        ->not->toContain('<template x-teleport')
        ->not->toContain('data-fltc-drawer-tab=');
});

it('renders a pin button for pinnable drawers and an actions slot in the header', function () {
    $html = Blade::render(<<<'BLADE'
        <x-fltc::drawer name="notes" label="Notes" pinnable width="30rem" offset="4rem" class="custom-class" wire:key="notes">
            <x-slot:actions><a href="/notes">all</a></x-slot:actions>
            body
        </x-fltc::drawer>
        BLADE);

    expect($html)
        ->toContain('data-fltc-drawer-pin')
        ->toContain('togglePin()')
        ->toContain('<a href="/notes">all</a>')
        ->toContain('custom-class')
        ->toContain('wire:key="notes"')
        ->toContain('top: 4rem; width: min(30rem, calc(100vw - 2.5rem));');
});

it('emits the drawer script only once per page', function () {
    $html = Blade::render(
        '<x-fltc::drawer name="a" label="A" /><x-fltc::drawer name="b" label="B" side="left" />'
    );

    expect(substr_count($html, 'if (! window.fltcDrawers)'))->toBe(1);
});

it('keeps the page container clear of drawer rails and pinned drawers', function () {
    $html = Blade::render('<x-fltc::container.page width="5xl" gutter="left" id="main">x</x-fltc::container.page>');

    expect($html)
        ->toContain('max-w-5xl')
        ->toContain('sm:ps-[calc(var(--fltc-drawer-pin-left,0px)_+_3rem)]')
        ->toContain('pe-4 sm:pe-6')
        ->toContain('id="main"');
});

/*
 * Form fields: typed inputs, inline mode, file, radio.
 */
function shareErrors(array $messages = []): void
{
    \Illuminate\Support\Facades\View::share('errors', (new \Illuminate\Support\ViewErrorBag)->put('default', new \Illuminate\Support\MessageBag($messages)));
}

it('renders exactly one type attribute on every typed input', function (string $tag, string $type) {
    shareErrors();
    $html = Blade::render("<x-fltc::form.input.{$tag} id=\"f\" />");

    expect(preg_match_all('/\stype="/', $html))->toBe(1)
        ->and($html)->toContain("type=\"{$type}\"")
        ->and($html)->toContain("fltc-form-input-{$tag}");
})->with([
    ['text', 'text'],
    ['number', 'number'],
    ['date', 'date'],
    ['time', 'time'],
    ['datetime', 'datetime-local'],
    ['email', 'email'],
    ['password', 'password'],
]);

it('takes the input type from the type prop instead of duplicating it', function () {
    shareErrors();
    $html = Blade::render('<x-fltc::form.input.text type="search" id="q" />');

    expect(preg_match_all('/\stype="/', $html))->toBe(1)->and($html)->toContain('type="search"');
});

it('passes min, max and step through to a number input', function () {
    shareErrors();
    $html = Blade::render('<x-fltc::form.input.number id="qty" min="0" max="10" step="2" value="4" />');

    expect($html)->toContain('min="0"')->toContain('max="10"')->toContain('step="2"')->toContain('value="4"');
});

it('pads the input for the icon only when there is one', function () {
    shareErrors();

    expect(Blade::render('<x-fltc::form.input.text id="a" />'))->toContain(' pl-3 ')->not->toContain('pl-10')
        ->and(Blade::render('<x-fltc::form.input.text id="a" icon="user" />'))->toContain('pl-10');
});

it('drops the bottom margin of inline fields and sizes their wrapper', function (string $tag) {
    shareErrors();

    expect(Blade::render("<x-fltc::{$tag} id=\"a\" />"))->toMatch('/^\s*<div class="mb-4 fltc-form-field[^"]*">/');

    $inline = Blade::render("<x-fltc::{$tag} id=\"a\" inline wrapperClass=\"w-48\" />");
    expect($inline)->toMatch('/^\s*<div class="fltc-form-field fltc-color-base w-48">/')->not->toContain('mb-4');
})->with(['form.input.text', 'form.input.number', 'form.input.select', 'form.input.file', 'form.textarea']);

it('renders a themed file input with accept, multiple and a Livewire model', function () {
    shareErrors();
    $html = Blade::render('<x-fltc::form.input.file id="photos" name="photos[]" label="Photos" accept="image/*" multiple model="photos" color="rose" />');

    expect($html)
        ->toContain('type="file"')
        ->toContain('name="photos[]"')
        ->toContain('accept="image/*"')
        ->toContain('multiple')
        ->toContain('wire:model="photos"')
        ->toContain('file:bg-rose-100')
        ->toContain('fltc-form-input-file')
        ->not->toContain('value=');
});

it('shows errors of each file of a multiple upload', function () {
    shareErrors(['photos.1' => ['The second photo is too large.']]);
    $html = Blade::render('<x-fltc::form.input.file id="photos" name="photos[]" />');

    expect($html)->toContain('The second photo is too large.')->toContain('aria-invalid="true"');
});

it('renders a radio group whose options share its name, model and theme', function () {
    shareErrors();
    $html = Blade::render(<<<'BLADE'
        <x-fltc::form.radio.group name="plan" label="Plan" value="pro" color="rose" horizontal required>
            <x-fltc::form.radio value="free" label="Free" />
            <x-fltc::form.radio value="pro">Pro</x-fltc::form.radio>
        </x-fltc::form.radio.group>
        <x-fltc::form.radio value="x" label="Standalone" />
        BLADE);

    expect($html)
        ->toContain('<fieldset')
        ->toContain('<legend')
        ->toContain('Plan')
        ->toContain('flex flex-wrap')
        ->and(substr_count($html, 'name="plan"'))->toBe(2)
        ->and(substr_count($html, 'accent-rose-600'))->toBe(2)
        ->and(substr_count($html, ' required'))->toBe(2)
        ->and($html)->toMatch('/value="pro"\s+checked/')
        ->not->toMatch('/value="free"\s+checked/')
        ->toContain('Pro</span>');

    // The standalone radio after the group must not inherit the group's name.
    expect(substr($html, strrpos($html, '<label')))->not->toContain('name="plan"');
});

it('binds radios to the group model instead of checking them server-side', function () {
    shareErrors();
    $html = Blade::render('<x-fltc::form.radio.group name="plan" model="plan" live><x-fltc::form.radio value="a" label="A" /></x-fltc::form.radio.group>');

    expect($html)->toContain('wire:model.live="plan"')->not->toContain('checked');
});

it('shows the radio group validation error', function () {
    shareErrors(['plan' => ['Pick a plan.']]);

    expect(Blade::render('<x-fltc::form.radio.group name="plan"><x-fltc::form.radio value="a" /></x-fltc::form.radio.group>'))
        ->toContain('Pick a plan.')->toContain('aria-describedby="plan-error"');
});

/*
 * Spinner, dropdown, tabs, pagination, confirm modal.
 */
it('renders a themed spinner that passes wire:loading through', function () {
    $html = Blade::render('<x-fltc::spinner color="rose" size="lg" wire:loading wire:target="save" />');

    expect($html)
        ->toContain('<svg')
        ->toContain('animate-spin')
        ->toContain('h-8 w-8')
        ->toContain('text-rose-500')
        ->toContain('wire:loading')
        ->toContain('wire:target="save"')
        ->toContain('role="status"')
        ->toContain('aria-label="Loading"');

    expect(Blade::render('<x-fltc::spinner color="current" />'))->toContain('text-current');
});

it('renders a dropdown whose items are links, buttons and method forms', function () {
    $html = Blade::render(<<<'BLADE'
        <x-fltc::dropdown color="rose" align="right"><x-slot:trigger><x-fltc::button>Actions</x-fltc::button></x-slot:trigger><x-fltc::dropdown.item href="/edit" icon="pencil">Edit</x-fltc::dropdown.item><x-fltc::dropdown.item wire:click="archive">Archive</x-fltc::dropdown.item><x-fltc::dropdown.item href="/posts/1" method="delete" color="red">Delete</x-fltc::dropdown.item><x-fltc::dropdown.item disabled>Locked</x-fltc::dropdown.item></x-fltc::dropdown>
        BLADE);

    expect($html)
        ->toContain('x-data=')
        ->toContain('role="menu"')
        ->toContain('origin-top-right')
        ->toMatch('/class="fltc-dropdown-menu fixed /')
        ->toContain('place()')
        ->toContain('fltc-dropdown-menu')
        ->toContain('Actions')
        ->toMatch('/<a[^>]*href="\/edit"[^>]*role="menuitem"/s')
        ->toContain('ph-pencil')
        ->toMatch('/<button[^>]*wire:click="archive"[^>]*type="button"/s')
        ->toContain('action="/posts/1"')
        ->toContain('name="_method" value="DELETE"')
        ->toContain('name="_token"')
        ->toContain('text-red-700')
        ->toMatch('/<button[^>]*disabled[^>]*>\s*Locked/s');

    // Items without a theme of their own take the dropdown's.
    expect($html)->toMatch('/class="[^"]*fltc-dropdown-item fltc-color-rose/');
});

it('renders tabs with panels shown by the active tab', function () {
    $html = Blade::render(<<<'BLADE'
        <x-fltc::tabs active="security" color="rose" id="settings" wire:model="tab"><x-slot:list><x-fltc::tabs.tab name="general">General</x-fltc::tabs.tab><x-fltc::tabs.tab name="security" icon="lock">Security</x-fltc::tabs.tab><x-fltc::tabs.tab name="billing" disabled>Billing</x-fltc::tabs.tab></x-slot:list><x-fltc::tabs.panel name="general">General panel</x-fltc::tabs.panel><x-fltc::tabs.panel name="security">Security panel</x-fltc::tabs.panel></x-fltc::tabs>
        BLADE);

    expect($html)
        ->toContain('x-modelable="active"')
        ->toContain('wire:model="tab"')
        ->toContain('id="settings"')
        ->toContain('role="tablist"')
        ->toContain('border-rose-200')
        ->toMatch('/id="settings-tab-security"[^>]*aria-selected="true"/s')
        ->toMatch('/id="settings-tab-general"[^>]*aria-selected="false"/s')
        ->toMatch('/data-tab="billing"[^>]*disabled/s')
        ->toMatch('/id="settings-panel-general"[^>]*style="display: none;"/s')
        ->not->toMatch('/id="settings-panel-security"[^>]*style="display: none;"/s')
        ->toContain('aria-labelledby="settings-tab-security"')
        ->toContain('ph-lock')
        ->toContain('border-rose-500');
});

it('cloaks the panels until Alpine picks the first tab when no tab is active', function () {
    $html = Blade::render('<x-fltc::tabs><x-slot:list><x-fltc::tabs.tab name="a">A</x-fltc::tabs.tab></x-slot:list><x-fltc::tabs.panel name="a">A panel</x-fltc::tabs.panel></x-fltc::tabs>');

    expect($html)->toContain('x-cloak')->not->toContain('display: none');
});

it('renders link tabs and marks the current one', function () {
    $html = Blade::render('<x-fltc::tabs><x-slot:list><x-fltc::tabs.tab href="/a" current>A</x-fltc::tabs.tab><x-fltc::tabs.tab href="/b">B</x-fltc::tabs.tab></x-slot:list></x-fltc::tabs>');

    expect($html)
        ->toMatch('/<a[^>]*href="\/a"[^>]*aria-current="page"/s')
        ->toMatch('/<a[^>]*href="\/b"[^>]*aria-selected="false"/s')
        ->not->toContain('x-on:click');
});

function fakePaginator(int $page, int $total = 57, int $perPage = 10): \Illuminate\Pagination\LengthAwarePaginator
{
    $items = collect(range(1, $total))->forPage($page, $perPage)->values();

    return new \Illuminate\Pagination\LengthAwarePaginator($items, $total, $perPage, $page, ['path' => '/customers']);
}

it('renders a paginator as links with a "showing x–y of z" summary', function () {
    $html = Blade::render('<x-fltc::nav.pagination :paginator="$p" class="mt-4" />', ['p' => fakePaginator(3)]);

    expect($html)
        ->toContain('<nav')
        ->toContain('mt-4')
        ->toMatch('/Showing\s*<span class="font-medium">21<\/span>–<span class="font-medium">30<\/span>\s*of\s*<span class="font-medium">57<\/span>/')
        ->toContain('href="/customers?page=1"')
        ->toContain('href="/customers?page=5"')
        ->toContain('href="/customers?page=6"')
        ->toContain('aria-current="page"')
        ->not->toContain('wire:click');
});

it('disables first and previous on the first page of a paginator', function () {
    $html = Blade::render('<x-fltc::nav.pagination :paginator="$p" />', ['p' => fakePaginator(1)]);

    expect($html)
        ->toMatch('/<button[^>]*disabled[^>]*aria-label="First page"/s')
        ->toMatch('/<button[^>]*disabled[^>]*aria-label="Previous page"/s')
        ->toContain('href="/customers?page=2"');
});

it('renders a paginator as Livewire gotoPage calls with the page name', function () {
    $html = Blade::render('<x-fltc::nav.pagination :paginator="$p" livewire />', ['p' => fakePaginator(2)]);

    expect($html)
        ->toContain('wire:click="gotoPage(3, &#039;page&#039;)"')
        ->toContain('wire:key="page_link_3"')
        ->not->toContain('href=');
});

it('renders paginators through the shipped pagination views', function () {
    expect((string) fakePaginator(2)->links('fltc::pagination.links'))->toContain('href="/customers?page=3"')
        ->and((string) fakePaginator(2)->links('fltc::pagination.livewire'))->toContain('gotoPage(3, &#039;page&#039;)');
});

it('renders only the summary when a paginator has a single page', function () {
    $html = Blade::render('<x-fltc::nav.pagination :paginator="$p" />', ['p' => fakePaginator(1, 4)]);

    expect($html)->toContain('Showing')->not->toContain('<button')->not->toContain('href=');
});

it('renders prev/next only for a simple paginator', function () {
    $p = new \Illuminate\Pagination\Paginator(range(1, 11), 10, 2, ['path' => '/feed']);
    $html = Blade::render('<x-fltc::nav.pagination :paginator="$p" />', ['p' => $p]);

    expect($html)
        ->toContain('aria-label="Previous page"')
        ->toContain('aria-label="Next page"')
        ->not->toContain('First page')
        ->not->toContain(' of ');
});

it('keeps the integer pagination API on Livewire gotoPage calls', function () {
    $html = Blade::render('<x-fltc::nav.pagination :currentPage="2" :totalPages="5" :start="1" :end="5" />');

    expect($html)
        ->toContain('wire:click="gotoPage(1)"')
        ->toContain('wire:click="gotoPage(5)"')
        ->not->toContain('Showing');
});

it('themes the confirm modal cancel button instead of hardcoding zinc', function () {
    expect(Blade::render('<x-fltc::modal.confirm name="c" title="Sure?" color="rose">x</x-fltc::modal.confirm>'))
        ->toContain('border-rose-')->not->toContain('zinc-300')
        ->and(Blade::render('<x-fltc::modal.confirm name="c" title="Sure?" cancelColor="amber" cancelLabel="Keep">x</x-fltc::modal.confirm>'))
        ->toContain('border-amber-')->toContain('Keep');
});

it('themes the modal panel and backdrop', function () {
    $html = Blade::render('<x-fltc::modal name="m" color="rose" maxWidth="2xl">x</x-fltc::modal>');

    expect($html)
        ->toMatch('/class="[^"]*fltc-modal fltc-color-rose/')
        ->toMatch('/class="fltc-modal-panel [^"]*max-w-2xl[^"]*border-rose-200[^"]*"/')
        ->toContain('bg-rose-950/50')
        ->not->toContain('zinc');

    expect(Blade::render('<x-fltc::modal name="m">x</x-fltc::modal>'))->toContain('border-base-200')->toContain('bg-base-950/50');
});

it('teleports the dropdown menu to the body with its hooks unless told not to', function () {
    $html = Blade::render('<x-fltc::dropdown color="rose" id="d1"><x-slot:trigger>Menu</x-slot:trigger><x-fltc::dropdown.item>a</x-fltc::dropdown.item></x-fltc::dropdown>');

    // The trigger and the Alpine scope stay in place; the menu leaves for <body> inside a
    // wrapper that copies the region's skin/theme and repeats the hooks the skins match on.
    expect($html)
        ->toContain('id="d1"')
        ->toMatch('/<template x-teleport="body"><div x-effect="open && syncRegion\(\$el\)"><div class="fltc-dropdown fltc-color-rose">\s*<div\s+x-ref="menu"/')
        ->toContain('$refs.menu.contains($event.target)');

    expect(Blade::render('<x-fltc::dropdown :teleport="false"><x-slot:trigger>Menu</x-slot:trigger><x-fltc::dropdown.item>a</x-fltc::dropdown.item></x-fltc::dropdown>'))
        ->not->toContain('x-teleport')
        ->toContain('x-ref="menu"');
});

it('teleports the modal overlay to the body unless told not to', function () {
    $html = Blade::render('<x-fltc::modal name="m" color="rose" id="m1" class="z-[60]" x-on:close="done = true">x</x-fltc::modal>');

    // Attributes stay on the wrapper, which holds the Alpine scope that dispatches
    // `close`; classes and hooks travel with the overlay, so skin selectors still match.
    expect($html)
        ->toMatch('/<div[^>]*id="m1"[^>]*>\s*<template x-teleport="body">/')
        ->toContain('x-on:close="done = true"')
        ->toMatch('/<template x-teleport="body">\s*<div[^>]*class="fltc-modal fltc-color-rose z-\[60\] fixed inset-0/')
        ->toContain('syncRegion($el)');

    expect(Blade::render('<x-fltc::modal name="m" :teleport="false">x</x-fltc::modal>'))->not->toContain('x-teleport')
        ->and(Blade::render('<x-fltc::modal.confirm name="c" title="Sure?" :teleport="false">x</x-fltc::modal.confirm>'))->not->toContain('x-teleport')
        ->and(Blade::render('<x-fltc::modal.confirm name="c" title="Sure?">x</x-fltc::modal.confirm>'))->toContain('x-teleport="body"');
});

it('passes the confirm modal theme to its panel, title and description', function () {
    $html = Blade::render('<x-fltc::modal.confirm name="c" title="Sure?" description="Really." color="rose">x</x-fltc::modal.confirm>');

    expect($html)
        ->toContain('border-rose-200')
        ->toMatch('/<h2[^>]*text-rose-900/')
        ->toMatch('/<p[^>]*fltc-subheading[^"]*text-rose-500/')
        ->not->toContain('zinc');
});

it('keeps the neutral heading colour when no theme is given', function () {
    expect(Blade::render('<x-fltc::heading>x</x-fltc::heading>'))->toContain('text-zinc-900')->not->toContain('fltc-color-');
});

it('renders a select without a built-in placeholder option', function () {
    shareErrors();
    $html = Blade::render('<x-fltc::form.input.select id="s"><option value="a">A</option></x-fltc::form.input.select>');

    expect(substr_count($html, '<option'))->toBe(1)->and($html)->not->toContain('Bitte');
    expect(Blade::render('<x-fltc::form.input.select id="s" placeholder="Choose…"><option value="a">A</option></x-fltc::form.input.select>'))
        ->toContain('<option value="" disabled selected>Choose…</option>');
});

it('themes pagination with one theme and marks the current page as the solid button', function () {
    $html = Blade::render('<x-fltc::nav.pagination :paginator="$p" color="rose" />', ['p' => fakePaginator(3)]);

    expect($html)
        ->toContain('fltc-color-rose')
        ->not->toContain('-sky-')
        ->toMatch('/fltc-button-solid[^"]*"[^>]*aria-current="page"/s')
        ->and(substr_count($html, 'fltc-button-solid'))->toBe(1);

    // The old names still work.
    expect(Blade::render('<x-fltc::nav.pagination :currentPage="2" :totalPages="3" :start="1" :end="3" mainColor="amber" accentColor="sky" />'))
        ->toContain('fltc-color-amber')->toContain('bg-sky-');
});

/*
 * Import plan, phase 1: runtime theme switching.
 */
it('renders a head script that restores the stored skin, theme and dark mode before paint', function () {
    $html = Blade::render('<x-fltc::theme.script skinStorageKey="app-skin" themeStorageKey="app-theme" skin="parchment" theme="dracula" nonce="abc" />');

    expect($html)
        ->toMatch('/<script\s+nonce="abc"\s*>/')
        ->toContain("localStorage.getItem('app-skin') || 'parchment'")
        ->toContain("setAttribute('data-skin', skin)")
        ->toContain("localStorage.getItem('app-theme') || 'dracula'")
        ->toContain("setAttribute('data-theme', theme)")
        ->toContain("localStorage.getItem('app-theme-custom')")
        ->toContain("setAttribute('data-theme-' + role, roles[role])")
        ->toContain("localStorage.getItem('theme')")
        ->toContain("classList.toggle('dark', dark)");

    expect(Blade::render('<x-fltc::theme.script />'))->toContain("'fltc-skin'")->toContain("'fltc-theme'")->toContain('|| null');
});

it('renders a theme picker with skin, theme and custom role selects and the dark-mode control', function () {
    shareErrors();
    $html = Blade::render('<x-fltc::theme.picker :skins="[\'default\', \'gothic\' => \'Dark gothic\']" :themes="[\'default\', \'dracula\', \'custom\']" :palettes="[\'rose\', \'zinc\']" skinStorageKey="app-skin" themeStorageKey="app-theme" color="rose" />');

    expect($html)
        ->toContain('fltc-theme-picker')
        ->toContain('x-model="value"')
        ->toContain("key: 'app-skin'")
        ->toContain("key: 'app-theme'")
        ->toContain('<option value="gothic">Dark gothic</option>')
        ->toContain('<option value="dracula">Dracula</option>')
        ->toContain('fltc-skin-change')
        ->toContain('fltc-theme-change')
        ->toContain('x-show="value === \'custom\'"')
        ->toContain('x-model="roles.primary"')
        ->toContain('x-model="roles.danger"')
        ->toContain('<option value="zinc">Zinc</option>')
        ->toContain('data-darkmode-group')
        ->toContain('border-rose-');

    expect(Blade::render('<x-fltc::theme.picker :mode="false" />'))->not->toContain('data-darkmode-group');

    // An empty list hides that select; without `custom` there are no role selects.
    expect(Blade::render('<x-fltc::theme.picker :themes="[]" :mode="false" />'))
        ->toContain('fltc-skin-change')->not->toContain('fltc-theme-change');
    expect(Blade::render('<x-fltc::theme.picker :themes="[\'default\', \'nord\']" :mode="false" />'))
        ->not->toContain('roles.primary');
});

/*
 * Phase 2: primitives.
 */
it('renders a segmented control with Alpine state, a hidden input and themed options', function () {
    $html = Blade::render('<x-fltc::segmented name="layout" value="list" color="rose" x-model="layout"><x-fltc::segmented.option value="card" icon="squares-four" label="Card" /><x-fltc::segmented.option value="list" icon="list">List</x-fltc::segmented.option><x-fltc::segmented.option value="x" label="Off" disabled /></x-fltc::segmented>');

    expect($html)
        ->toContain('role="group"')
        ->toContain('x-modelable="value"')
        ->toContain('x-model="layout"')
        ->toContain('<input type="hidden" name="layout" value="list" x-bind:value="value" />')
        ->toMatch('/data-value="list"\s+aria-pressed="true"/')
        ->toMatch('/data-value="card"\s+aria-pressed="false"/')
        ->toContain('x-on:click="value = \'card\'"')
        ->toMatch('/class="[^"]*fltc-segmented-option fltc-color-rose/')
        ->toMatch('/data-value="x"[^>]*disabled/s');
});

it('renders the dark-mode toggle through the segmented control without Alpine', function () {
    $html = Blade::render('<x-fltc::darkmode.toggle color="rose" />');

    expect($html)
        ->toContain('fltc-segmented')
        ->toContain('fltc-darkmode-toggle-group')
        ->toContain('data-darkmode-group')
        ->toContain('data-theme-value="system"')
        ->not->toContain('x-data');
});

it('renders link, toggle and removable chips with a count', function () {
    $link = Blade::render('<x-fltc::badge href="/tags/php" icon="tag" :count="12" color="rose">php</x-fltc::badge>');
    expect($link)->toMatch('/^<a [^>]*href="\/tags\/php"/')->toContain('ph-tag')->toContain('fltc-badge-count')->toContain('>12</span>');

    $toggle = Blade::render('<x-fltc::badge variant="toggle" name="genres[]" value="scifi" checked wire:model.live="genres" class="ml-1" color="rose">Sci-fi</x-fltc::badge>');
    expect($toggle)
        ->toMatch('/^<label [^>]*class="[^"]*ml-1/')
        ->toMatch('/<input wire:model.live="genres" type="checkbox" class="peer sr-only"\s+name="genres\[\]"\s+value="scifi" checked/')
        ->toContain('has-[:checked]:bg-rose-600');

    $removable = Blade::render('<x-fltc::badge removable value="7">Draft</x-fltc::badge>');
    expect($removable)->toContain('fltc-badge-remove')->toContain('aria-label="Remove"')->toContain("badge-remove', '7'");
});

it('passes the chip cloud theme to its chips', function () {
    $html = Blade::render('<x-fltc::badge.cloud color="rose" label="Tags"><x-fltc::badge>a</x-fltc::badge><x-fltc::badge color="amber">b</x-fltc::badge></x-fltc::badge.cloud><x-fltc::badge>after</x-fltc::badge>');

    expect($html)
        ->toContain('flex flex-wrap')
        ->toContain('aria-label="Tags"')
        ->toMatch('/fltc-badge fltc-color-rose[^>]*>\s*a/')
        ->toMatch('/fltc-badge fltc-color-amber[^>]*>\s*b/')
        ->toMatch('/fltc-badge fltc-color-base[^>]*>\s*after/');
});

it('renders a sparkline with gaps, a threshold and hover titles', function () {
    $html = Blade::render('<x-fltc::sparkline color="primary" label="TPS" :values="[20, null, 18, 17]" :titles="[\'a\', \'b\', \'c\', \'d\']" :threshold="18" below :max="20" />');

    expect($html)
        ->toContain('fltc-sparkline')
        ->toContain('role="img"')
        ->toContain('aria-label="TPS"')
        ->toContain('stroke-dasharray="3 3"')
        ->toContain('<title>a</title>')
        ->toContain('<title>d</title>')
        ->not->toContain('<title>b</title>')
        ->toMatch('/d="M30 3h0M150 [\d.]+L210 [\d.]+"/')
        ->toMatch('/fltc-sparkline-marker[^"]*text-danger-500/');
});

it('renders an empty sparkline without a line', function () {
    $html = Blade::render('<x-fltc::sparkline label="Players" :values="[null, null]" summary="No data yet" />');

    expect($html)
        ->toContain('aria-label="No data yet"')
        ->not->toContain('fltc-sparkline-line');
});

it('renders a single progress bar', function () {
    $html = Blade::render('<x-fltc::progress :value="30" :max="120" color="rose" label="Upload" showValue />');

    expect($html)
        ->toContain('role="progressbar"')
        ->toContain('aria-valuenow="30"')
        ->toContain('aria-valuemax="120"')
        ->toContain('style="width: 25%"')
        ->toContain('bg-rose-500')
        ->toContain('Upload')
        ->toContain('25%');
});

it('renders a split progress bar with a legend', function () {
    $html = Blade::render('<x-fltc::progress :max="10" legend><x-fltc::progress.segment :value="5" color="green" label="Read" /><x-fltc::progress.segment :value="2.5" color="amber" label="Reading" /></x-fltc::progress>');

    expect($html)
        ->toContain('aria-valuenow="7.5"')
        ->toMatch('/bg-green-500[^"]*fltc-progress-segment[^"]*" style="width: 50%"/')
        ->toMatch('/bg-amber-500[^"]*fltc-progress-segment[^"]*" style="width: 25%"/')
        ->toContain('fltc-progress-legend')
        ->toContain('Reading')
        ->toContain('2.5');
});

it('switches a meter to the warning and danger themes at its threshold and limit', function () {
    $ok = Blade::render('<x-fltc::progress variant="meter" label="Storage" :value="40" :max="100" unit="MB" color="sky" />');
    $warn = Blade::render('<x-fltc::progress variant="meter" label="Storage" :value="85" :max="100" unit="MB" color="sky" />');
    $full = Blade::render('<x-fltc::progress variant="meter" label="Storage" :value="120" :max="100" unit="MB" color="sky" />');

    expect($ok)->toContain('40 MB / 100 MB')->toContain('bg-sky-500')
        ->and($warn)->toContain('bg-warning-500')->not->toContain('bg-sky-500')
        ->and($full)->toContain('bg-danger-500')->toContain('style="width: 100%"');
});

it('renders an empty state with icon, title, text and actions', function () {
    $html = Blade::render('<x-fltc::empty icon="books" title="No stories yet" color="rose" bordered>Write your first one.<x-slot:actions><x-fltc::button>New story</x-fltc::button></x-slot:actions></x-fltc::empty>');

    expect($html)
        ->toContain('fltc-empty fltc-color-rose')
        ->toContain('border-dashed')
        ->toContain('ph-books')
        ->toContain('No stories yet')
        ->toContain('Write your first one.')
        ->toContain('fltc-empty-actions')
        ->toContain('New story');
});

it('renders the error panel variant of the message box', function () {
    $html = Blade::render('<x-fltc::messagebox variant="error">The import failed.<x-slot:details summary="Stack trace">at line 3</x-slot:details><x-slot:actions><x-fltc::button>Retry</x-fltc::button></x-slot:actions></x-fltc::messagebox>');

    expect($html)
        ->toContain('role="alert"')
        ->toContain('fltc-color-danger')
        ->toContain('Something went wrong')
        ->toContain('ph-warning-circle')
        ->toContain('<details')
        ->toContain('Stack trace')
        ->toContain('at line 3')
        ->toContain('Retry');

    expect(Blade::render('<x-fltc::messagebox title="Note">x</x-fltc::messagebox>'))->toContain('fltc-color-base')->not->toContain('<details');
});

/*
 * Phase 3: form helpers and status.
 */
it('wraps a custom control in a field with label, note and error', function () {
    shareErrors(['color' => ['Pick a colour.']]);
    $html = Blade::render('<x-fltc::form.field label="Colour" note="Used for your profile." for="color" required color="rose"><input id="color" type="color" /></x-fltc::form.field>');

    expect($html)
        ->toContain('fltc-form-field')
        ->toContain('for="color"')
        ->toContain('<input id="color" type="color" />')
        ->toContain('id="color-note"')
        ->toContain('Used for your profile.')
        ->toContain('id="color-error"')
        ->toContain('Pick a colour.');
});

it('renders a note under inputs and points aria-describedby at it', function () {
    shareErrors(['email' => ['Taken.']]);
    $html = Blade::render('<x-fltc::form.input.email id="email" note="We never share it." />');

    expect($html)->toContain('We never share it.')->toContain('aria-describedby="email-note email-error"')->toContain('Taken.');
});

it('renders a settings section with title, hint and actions', function () {
    $html = Blade::render('<x-fltc::form.section title="Profile" hint="Shown to readers." split color="rose">fields<x-slot:actions><x-fltc::button>Save</x-fltc::button></x-slot:actions></x-fltc::form.section>');

    expect($html)
        ->toContain('<section')
        ->toContain('md:grid-cols-3')
        ->toContain('md:col-span-2')
        ->toContain('Profile')
        ->toContain('Shown to readers.')
        ->toContain('text-rose-900')
        ->toContain('fltc-form-section-actions');
});

it('renders a star rating with half stars and an accessible label', function () {
    $html = Blade::render('<x-fltc::rating value="3.4" color="amber" showValue />');

    expect($html)
        ->toContain('role="img"')
        ->toContain('aria-label="3.5 out of 5 stars"')
        ->and(substr_count($html, 'data-star="full"'))->toBe(3)
        ->and(substr_count($html, 'data-star="half"'))->toBe(1)
        ->and(substr_count($html, 'data-star="empty"'))->toBe(1)
        ->and($html)->toContain('clip-path: inset(0 50% 0 0)')->toContain('text-amber-500')->toContain('>3.5</span>');
});

it('renders a star rating picker with a hidden input and Livewire model', function () {
    shareErrors();
    $html = Blade::render('<x-fltc::form.rating name="score" label="Your rating" :value="2" model="score" color="amber" />');

    expect($html)
        ->toContain('role="radiogroup"')
        ->toContain('x-modelable="value"')
        ->toContain('wire:model="score"')
        ->toContain('<input type="hidden" name="score" value="2"')
        ->and(substr_count($html, 'role="radio"'))->toBe(5)
        ->and($html)->toMatch('/aria-label="2 stars"\s+aria-checked="true"/')
        ->toContain('aria-label="1 star"')
        ->toContain('x-on:keydown.arrow-right.prevent="step(1)"');
});

it('renders every save state and shows the one named by data-state', function () {
    $html = Blade::render('<x-fltc::status state="saving" x-bind:data-state="status" />');

    expect($html)
        ->toContain('data-state="saving"')
        ->toContain('x-bind:data-state="status"')
        ->toContain('group/status')
        ->toContain('group-data-[state=saving]/status:inline-flex')
        ->toContain('Unsaved changes')
        ->toContain('Saved')
        ->toContain('fltc-spinner')
        ->toContain('fltc-status-error fltc-color-danger');

    expect(Blade::render('<x-fltc::status color="primary" :labels="[\'saved\' => \'Stored\']" />'))
        ->toContain('Stored')->toContain('fltc-status-live fltc-color-primary')->not->toContain('fltc-color-danger');
});

/*
 * Import plan, phase 4: media.
 */
it('renders a cover with a fixed ratio and a placeholder that takes over on load errors', function () {
    $html = Blade::render('<x-fltc::cover src="/c.jpg" alt="Dune" ratio="2/3" size="thumb" color="rose" />');

    expect($html)
        ->toContain('aspect-[2/3]')
        ->toContain('w-24')
        ->toContain('src="/c.jpg"')
        ->toContain('object-cover')
        ->toContain('onerror=')
        ->toMatch('/fltc-cover-fallback[^"]*bg-rose-100[^"]*"\s+hidden/')
        ->toContain('NO COVER');

    $empty = Blade::render('<x-fltc::cover fallback="Kein Bild" ratio="5/7" />');
    expect($empty)->not->toContain('<img')->not->toMatch('/fltc-cover-fallback[^"]*"\s+hidden/')
        ->toContain('Kein Bild')->toContain('aspect-ratio: 5 / 7;');
});

it('renders a media card with all slots and a stretched title link', function () {
    $html = Blade::render(<<<'BLADE'
        <x-fltc::media-card layout="list" href="/books/1" color="rose" x-bind:data-layout="layout"><x-slot:cover><x-fltc::cover /></x-slot:cover><x-slot:title>Dune</x-slot:title><x-slot:meta>Frank Herbert · 1965</x-slot:meta><x-slot:badges><x-fltc::badge>sci-fi</x-fltc::badge></x-slot:badges><x-slot:footer>412 pages</x-slot:footer><x-slot:actions><x-fltc::button>Read</x-fltc::button></x-slot:actions></x-fltc::media-card>
        BLADE);

    expect($html)
        ->toContain('<article data-layout="list"')
        ->toContain('x-bind:data-layout="layout"')
        ->toContain('group/media')
        ->toContain('group-data-[layout=compact]/media:hidden')
        ->toMatch('/<a href="\/books\/1" class="after:absolute after:inset-0/')
        ->toContain('fltc-media-card-cover')
        ->toContain('Frank Herbert')
        ->toContain('sci-fi')
        ->toContain('412 pages')
        ->toContain('fltc-media-card-actions')
        ->toContain('hover:border-rose-300');

    expect(Blade::render('<x-fltc::media-card layout="poster"><x-slot:title>x</x-slot:title></x-fltc::media-card>'))->toContain('data-layout="card"');
});

it('renders a sticky action bar and its quiet variant', function () {
    $html = Blade::render('<x-fltc::action-bar title="Unpublished draft" icon="pencil-simple" sticky offset="4rem" color="amber">Only you can see it.<x-slot:actions><x-fltc::button>Publish</x-fltc::button></x-slot:actions></x-fltc::action-bar>');

    expect($html)
        ->toContain('role="region"')
        ->toContain('aria-label="Unpublished draft"')
        ->toContain('sticky')
        ->toContain('top: 4rem;')
        ->toContain('bg-amber-100')
        ->toContain('Only you can see it.')
        ->toContain('Publish');

    expect(Blade::render('<x-fltc::action-bar quiet title="x" />'))->toContain('border-dashed')->not->toContain('sticky');
});

/*
 * Phase 5: reveal and context.
 */
it('renders an inline spoiler that reveals on click and stays revealed', function () {
    $html = Blade::render('<x-fltc::spoiler color="rose">Snape kills Dumbledore</x-fltc::spoiler>');

    expect($html)
        ->toContain('x-data="{ shown: false, peek: false }"')
        ->toContain('x-on:click="shown = true"')
        ->toContain('role="button"')
        ->toContain('data-revealed="false"')
        ->toContain('text-transparent')
        ->toContain('bg-rose-500')
        ->not->toContain('mouseenter');

    expect(Blade::render('<x-fltc::spoiler reveal="hover">x</x-fltc::spoiler>'))->toContain('x-on:mouseenter="peek = true"');
});

it('renders a spoiler gate with a blurred body, overlay and replaceable slots', function () {
    $html = Blade::render('<x-fltc::spoiler variant="gate" title="Ending ahead" buttonLabel="Reveal">Body text</x-fltc::spoiler>');

    expect($html)
        ->toContain('reveal() { this.shown = true }')
        ->toContain('blur-md')
        ->toContain('Ending ahead')
        ->toContain('x-on:click="reveal()"')
        ->toContain('Reveal')
        ->toContain('Body text');

    $custom = Blade::render('<x-fltc::spoiler variant="gate" title="The answer">Body<x-slot:message>Try the riddle first.</x-slot:message><x-slot:button><button x-on:click="reveal()">Show the answer</button></x-slot:button></x-fltc::spoiler>');
    expect($custom)->toContain('Try the riddle first.')->toContain('Show the answer')->not->toContain('Show anyway');
});

it('renders an info card with a hover preview and an inline full card', function () {
    $html = Blade::render('<x-fltc::infocard title="Ada Lovelace" icon="user" image="/ada.jpg" href="/wiki/ada" color="rose">First programmer.<x-slot:trigger>Ada</x-slot:trigger><x-slot:actions><x-fltc::button>Follow</x-fltc::button></x-slot:actions></x-fltc::infocard>');

    expect($html)
        ->toContain('fltc-infocard-trigger')
        ->toContain("window.matchMedia('(hover: hover)')")
        ->toContain('x-on:mouseenter="if (canHover && ! open) peek = true"')
        ->toContain('role="tooltip"')
        ->toContain('fltc-infocard-card')
        ->toContain('line-clamp-3')
        ->toContain('href="/wiki/ada"')
        ->toContain('Read more')
        ->toContain('Follow')
        ->and(substr_count($html, 'First programmer.'))->toBe(2);

    expect(Blade::render('<x-fltc::infocard :preview="false">y<x-slot:trigger>x</x-slot:trigger></x-fltc::infocard>'))->not->toContain('role="tooltip"');
});

it('renders a timeline whose items take its theme', function () {
    $html = Blade::render('<x-fltc::timeline color="rose"><x-fltc::timeline.item time="Today" datetime="2026-10-13" title="Chapter 12" href="/c/12">Published.</x-fltc::timeline.item><x-fltc::timeline.item title="Started" icon="flag" color="amber" /></x-fltc::timeline>');

    expect($html)
        ->toContain('<ol')
        ->toContain('border-s-2')
        ->toContain('<time class="fltc-timeline-time')
        ->toContain('datetime="2026-10-13"')
        ->toContain('href="/c/12"')
        ->toContain('Published.')
        ->toMatch('/fltc-timeline-item fltc-color-rose/')
        ->toMatch('/fltc-timeline-item fltc-color-amber/')
        ->toContain('ph-flag');
});

/*
 * Phase 6: files.
 */
it('chooses the file card preview from the extension', function () {
    $image = Blade::render('<x-fltc::file-card name="cover.PNG" href="/f/cover.png" :size="1536000" />');
    expect($image)->toContain('<img src="/f/cover.png"')->toContain('png · 1.5 MB')->toContain('href="/f/cover.png"');

    $text = Blade::render('<x-fltc::file-card name="notes.md" excerpt="# Chapter one" />');
    expect($text)->toContain('fltc-file-card-excerpt')->toContain('# Chapter one');

    expect(Blade::render('<x-fltc::file-card name="draft.docx" size="12 KB" />'))->toContain('ph-file-doc')->toContain('docx · 12 KB')
        ->and(Blade::render('<x-fltc::file-card name="notes.md" />'))->toContain('ph-file-text')
        ->and(Blade::render('<x-fltc::file-card name="archive" extension="zip" />'))->toContain('ph-file-zip')
        ->and(Blade::render('<x-fltc::file-card name="x.bin" />'))->toMatch('/\bph-file(?![\w-])/');

    $actions = Blade::render('<x-fltc::file-card name="a.pdf"><x-slot:actions><x-fltc::button>Delete</x-fltc::button></x-slot:actions></x-fltc::file-card>');
    expect($actions)->toContain('ph-file-pdf')->toContain('fltc-file-card-actions')->toContain('Delete');
});

it('renders an upload drop zone around a real file input', function () {
    shareErrors(['photos.0' => ['Too large.']]);
    $html = Blade::render('<x-fltc::form.upload id="photos" name="photos[]" label="Photos" note="Up to 5 MB each." accept="image/*" multiple model="photos" color="rose" />');

    expect($html)
        ->toContain('fltc-form-upload')
        ->toContain('<label')
        ->toContain('for="photos"')
        ->toMatch('/<input[^>]*type="file"[^>]*name="photos\[\]"[^>]*class="sr-only"[^>]*accept="image\/\*"[^>]*multiple[^>]*wire:model="photos"/s')
        ->toContain('x-on:drop.prevent="drop($event)"')
        ->toContain("dispatchEvent(new Event('change'")
        ->toContain('Drop files here or click to browse')
        ->toContain('border-rose-300')
        ->toContain('x-for="file in files"')
        ->toContain('Up to 5 MB each.')
        ->toContain('Too large.')
        ->toContain('aria-invalid="true"');

    expect(Blade::render('<x-fltc::form.upload id="cv" />'))->toContain('Drop a file here or click to browse')->not->toContain(' multiple');
});

it('marks the active navbar link with a continuous underline', function () {
    $html = Blade::render('<x-fltc::nav.navbar.link href="#" color="rose" active>Home</x-fltc::nav.navbar.link>');

    expect($html)
        ->toContain('aria-current="page"')
        ->toContain('bg-rose-100 dark:bg-rose-800')
        ->toContain('shadow-[inset_0_-2px_0_currentColor]')
        ->not->toContain('underline');

    expect(Blade::render('<x-fltc::nav.navbar.link href="#">Home</x-fltc::nav.navbar.link>'))->not->toContain('aria-current');
});

it('derives the active navbar link from the current URL', function () {
    $this->get('/invoices/42');

    expect(Blade::render('<x-fltc::nav.navbar.link href="/invoices/42">A</x-fltc::nav.navbar.link>'))->toContain('aria-current="page"')
        ->and(Blade::render('<x-fltc::nav.navbar.link href="/invoices" activePattern="invoices/*">A</x-fltc::nav.navbar.link>'))->toContain('aria-current="page"')
        ->and(Blade::render('<x-fltc::nav.navbar.link href="/customers">A</x-fltc::nav.navbar.link>'))->not->toContain('aria-current');
});

/*
 * Table cards (stack) and the data table.
 */
function shareNoErrors(): void
{
    \Illuminate\Support\Facades\View::share('errors', new \Illuminate\Support\ViewErrorBag);
}

it('stacks table rows into cards below the breakpoint', function () {
    $html = Blade::render('<x-fltc::table stack="md">
        <x-fltc::table.head><x-fltc::table.row><x-fltc::table.cell as="th">Name</x-fltc::table.cell></x-fltc::table.row></x-fltc::table.head>
        <tbody><x-fltc::table.row>
            <x-fltc::table.cell card="title" label="Name">Ada</x-fltc::table.cell>
            <x-fltc::table.cell label="E-Mail">ada@example.org</x-fltc::table.cell>
            <x-fltc::table.cell card="actions" label="Aktionen"><button>Edit</button></x-fltc::table.cell>
            <x-fltc::table.cell card="hide" label="ID">7</x-fltc::table.cell>
        </x-fltc::table.row></tbody>
    </x-fltc::table>');

    expect($html)
        ->toContain('max-md:[&amp;&gt;thead]:hidden')
        ->toContain('max-md:rounded-lg max-md:border')
        ->toContain('<span class="fltc-table-cell-label hidden max-md:block')
        ->toContain('>E-Mail</span>')
        ->toContain('max-md:hidden')
        ->toContain('fltc-table-cell-value')
        // title and actions lead / close the card without a label
        ->not->toContain('>Name</span>')
        ->not->toContain('>Aktionen</span>');
});

it('keeps plain tables and floating tables unstacked', function () {
    $plain = Blade::render('<x-fltc::table><tbody><x-fltc::table.row><x-fltc::table.cell label="Name">Ada</x-fltc::table.cell></x-fltc::table.row></tbody></x-fltc::table>');
    $floating = Blade::render('<x-fltc::table floating stack="md"><tbody><x-fltc::table.row><x-fltc::table.cell label="Name">Ada</x-fltc::table.cell></x-fltc::table.row></tbody></x-fltc::table>');

    foreach ([$plain, $floating] as $html) {
        expect($html)->not->toContain('max-md:')->not->toContain('fltc-table-cell-label')->not->toContain('fltc-table-cell-value');
    }
});

it('hands the card layout to rows inside card rows', function () {
    $html = Blade::render('<x-fltc::card><x-fltc::card.rows stack="sm"><x-fltc::table.row><x-fltc::table.cell label="Name">Ada</x-fltc::table.cell></x-fltc::table.row></x-fltc::card.rows></x-fltc::card>');

    expect($html)->toContain('max-sm:[&amp;&gt;thead]:hidden')->toContain('max-sm:rounded-lg')->toContain('>Name</span>');
});

it('debounces a live text input', function () {
    shareNoErrors();

    expect(Blade::render('<x-fltc::form.input.text id="q" model="search" live debounce="500ms" />'))->toContain('wire:model.live.debounce.500ms="search"')
        ->and(Blade::render('<x-fltc::form.input.text id="q" model="search" live />'))->toContain('wire:model.live="search"')
        ->and(Blade::render('<x-fltc::form.input.text id="q" model="search" debounce="500ms" />'))->toContain('wire:model="search"')->not->toContain('debounce');
});

it('renders a data table with toolbar, cards and pagination', function () {
    shareNoErrors();

    $html = Blade::render('<x-fltc::data-table :paginator="$p" search="search" per-page="perPage" accent-color="primary" id="users">
        <x-slot:filters><select id="role"></select></x-slot:filters>
        <x-slot:actions><button>New</button></x-slot:actions>
        <x-slot:head><x-fltc::table.row><x-fltc::table.cell as="th">Name</x-fltc::table.cell></x-fltc::table.row></x-slot:head>
        @foreach ($p as $n)
            <x-fltc::table.row><x-fltc::table.cell card="title" label="Name">User {{ $n }}</x-fltc::table.cell><x-fltc::table.cell label="Nr.">{{ $n }}</x-fltc::table.cell></x-fltc::table.row>
        @endforeach
    </x-fltc::data-table>', ['p' => fakePaginator(2)]);

    expect($html)
        ->toContain('fltc-data-table ')
        ->toContain('fltc-data-table-toolbar')
        ->toContain('id="users-search"')
        ->toContain('wire:model.live.debounce.300ms="search"')
        ->toContain('id="users-per-page"')
        ->toContain('wire:model.live="perPage"')
        ->toContain('<option value="25">25</option>')
        ->toContain('<select id="role">')
        ->toContain('fltc-data-table-actions')
        ->toContain('User 11')
        ->toContain('User 20')
        ->not->toContain('User 21')
        // rows in the slot get the table's card classes through the data table
        ->toContain('max-md:rounded-lg')
        ->toContain('>Nr.</span>')
        ->toContain('wire:click="gotoPage(3')
        ->toContain('fltc-nav-pagination-summary')
        ->toContain('wire:loading.class.delay="opacity-60"');
});

it('shows the empty state of a data table without rows', function () {
    shareNoErrors();

    $empty = new \Illuminate\Pagination\LengthAwarePaginator([], 0, 10, 1);

    $html = Blade::render('<x-fltc::data-table :paginator="$p" search="search" empty-title="Keine Akten"><x-fltc::table.row><x-fltc::table.cell>never</x-fltc::table.cell></x-fltc::table.row></x-fltc::data-table>', ['p' => $empty]);
    expect($html)->toContain('Keine Akten')->toContain('fltc-empty')->not->toContain('never')->not->toContain('<table');

    $custom = Blade::render('<x-fltc::data-table :empty="true"><x-slot:empty-state><p>Nothing here</p></x-slot:empty-state></x-fltc::data-table>');
    expect($custom)->toContain('Nothing here')->not->toContain('fltc-empty')->not->toContain('fltc-data-table-toolbar');
});

it('renders a data table without Livewire wiring', function () {
    shareNoErrors();

    $html = Blade::render('<x-fltc::data-table :paginator="$p" :livewire="false" stack="none"><x-fltc::table.row><x-fltc::table.cell label="Nr.">1</x-fltc::table.cell></x-fltc::table.row></x-fltc::data-table>', ['p' => fakePaginator(1)]);

    expect($html)->not->toContain('wire:click')->not->toContain('wire:model')->not->toContain('wire:loading')->not->toContain('fltc-data-table-toolbar')->not->toContain('max-md:')->toContain('href="/customers?page=2"');
});

it('aligns card values right but keeps the card title left', function () {
    $html = Blade::render('<x-fltc::table stack="md"><tbody><x-fltc::table.row>
        <x-fltc::table.cell card="title" label="Name" id="t">Ada</x-fltc::table.cell>
        <x-fltc::table.cell label="Plan" id="v">Pro</x-fltc::table.cell>
    </x-fltc::table.row></tbody></x-fltc::table>');

    preg_match('/<td[^>]*id="t"[^>]*>/', $html, $title);
    preg_match('/<td[^>]*id="v"[^>]*>/', $html, $value);
    expect($title[0])->toContain('max-md:text-left')->not->toContain('max-md:text-right')
        ->and($value[0])->toContain('max-md:text-right');
});

it('keeps the icon margin classes literal in the source for Tailwind', function () {
    $source = file_get_contents(__DIR__.'/../src/View/Components/Icon.php');

    expect($source)->toContain("'me-2'")->toContain("'ms-2'")
        ->and(Blade::render('<x-fltc::button icon="plus">New</x-fltc::button>'))->toContain('me-2');
});

/* ---- field options: aside, note toggle, explicit error ---- */

it('renders an aside next to the label of every field', function (string $tag) {
    shareErrors();
    $html = Blade::render("<x-fltc::{$tag} id=\"f\" label=\"Name\"><x-slot:aside>saved 12:03</x-slot:aside></x-fltc::{$tag}>");

    expect($html)->toContain('fltc-form-field-head')->toMatch('/fltc-form-field-aside[^>]*>saved 12:03</');
})->with(['form.input.text', 'form.input.select', 'form.input.file', 'form.textarea', 'form.upload', 'form.rating']);

it('hides the note behind an info button with noteToggle', function () {
    shareErrors();
    $html = Blade::render('<x-fltc::form.input.text id="iban" label="IBAN" note="Without spaces" noteToggle />');

    expect($html)
        ->toContain('x-data="{ noteOpen: false }"')
        ->toContain('aria-controls="iban-note"')
        ->toMatch('/id="iban-note"[^>]*x-show="noteOpen"/');

    expect(Blade::render('<x-fltc::form.input.text id="iban" label="IBAN" note="Without spaces" />'))
        ->not->toContain('noteOpen')->not->toContain('fltc-form-field-head');
});

it('shows an explicit error instead of the error bag, with an icon', function () {
    shareErrors(['amount' => 'From the bag']);
    $html = Blade::render('<x-fltc::form.input.number id="amount" label="Amount" error="Too high" errorIcon="warning-circle" />');

    expect($html)
        ->toContain('Too high')->not->toContain('From the bag')
        ->toContain('aria-invalid="true"')
        ->toContain('ph-warning-circle')
        ->toContain('text-danger-600');
});

it('renders compact inputs and selects with size sm', function () {
    shareErrors();

    expect(Blade::render('<x-fltc::form.input.date id="d" size="sm" inline />'))->toContain('h-8 py-1 text-sm')
        ->and(Blade::render('<x-fltc::form.input.select id="s" size="sm"><option>a</option></x-fltc::form.input.select>'))->toContain('h-8 py-1 text-sm')
        ->and(Blade::render('<x-fltc::form.input.text id="t" />'))->toContain(' py-2 ')->not->toContain('h-8');
});

it('offers suggestions through a datalist and sets monospace type', function () {
    shareErrors();
    $html = Blade::render('<x-fltc::form.input.text id="key" mono :suggestions="[\'alpha\', \'beta\' => \'Beta (2)\']" />');

    expect($html)
        ->toContain('list="key-suggestions"')
        ->toContain('<datalist id="key-suggestions">')
        ->toContain('<option value="alpha"></option>')
        ->toContain('<option value="beta">Beta (2)</option>')
        ->toContain('font-mono');
});

it('renders upload actions shown once files are chosen', function () {
    shareErrors();
    $html = Blade::render('<x-fltc::form.upload id="doc" label="Document"><x-slot:actions><x-fltc::button x-on:click="clear()">Cancel</x-fltc::button></x-slot:actions></x-fltc::form.upload>');

    expect($html)->toContain('fltc-form-upload-actions')->toContain('clear()')->toMatch('/fltc-form-upload-actions[^>]*x-show="files.length"/');
});

it('puts labels or icons on both sides of a toggle', function () {
    $html = Blade::render('<x-fltc::form.checkbox variant="toggle" id="t" iconOff="x" iconOn="check" labelOn="yes" />');

    expect($html)
        ->toMatch('/fltc-form-checkbox-off[^"]*".*ph-x/s')
        ->toMatch('/fltc-form-checkbox-on[^"]*".*ph-check.*yes/s');
    expect(strpos($html, 'fltc-form-checkbox-off'))->toBeLessThan(strpos($html, 'fltc-form-checkbox-track'))
        ->and(strpos($html, 'fltc-form-checkbox-track'))->toBeLessThan(strpos($html, 'fltc-form-checkbox-on'));
});

it('renders radio options as cards with descriptions', function () {
    shareErrors();
    $html = Blade::render('<x-fltc::form.radio.group name="plan" variant="cards" color="primary"><x-fltc::form.radio value="a" label="Basic" description="For one person" /><x-fltc::form.radio value="b" label="Team" /></x-fltc::form.radio.group>');

    expect(substr_count($html, 'fltc-form-radio-card'))->toBe(2)
        ->and($html)->toContain('has-[:checked]:border-primary-500')
        ->toContain('fltc-form-radio-description')->toContain('For one person');
});

it('renders a stand-alone error from the bag, the slot or a message', function () {
    shareErrors(['items.0' => 'First item is missing']);

    expect(Blade::render('<x-fltc::form.error name="items" icon="warning" />'))
        ->toContain('First item is missing')->toContain('id="items-error"')->toContain('text-danger-600')->toContain('ph-warning')
        ->and(Blade::render('<x-fltc::form.error>Typed</x-fltc::form.error>'))->toContain('Typed')
        ->and(trim(Blade::render('<x-fltc::form.error name="nothing" />')))->toBe('');
});

it('fills a date range from presets', function () {
    shareErrors();
    $html = Blade::render('<x-fltc::form.daterange fromModel="from" toModel="to" :presets="[\'this-month\', \'Q1\' => [\'2026-01-01\', \'2026-03-31\']]" />');

    expect($html)
        ->toContain('wire:model="from"')->toContain('wire:model="to"')
        ->toContain('x-ref="from"')->toContain('x-ref="to"')
        ->toContain("apply('2026-01-01', '2026-03-31')")
        ->toContain('This month')->toContain('Q1');

    expect(\Fsteltenkamp\TwcssComponents\View\Components\Form\Daterange::range('last-month', \Illuminate\Support\Carbon::parse('2026-03-31')))
        ->toBe(['label' => 'Last month', 'from' => '2026-02-01', 'to' => '2026-02-28']);
});

/* ---- navigation: heights, pinnable sidebar, breadcrumbs, links ---- */

it('sets the navbar height and the sidebar head height', function () {
    expect(Blade::render('<x-fltc::nav.navbar height="sm">x</x-fltc::nav.navbar>'))->toContain('flex h-12 items-center')
        ->and(Blade::render('<x-fltc::nav.navbar>x</x-fltc::nav.navbar>'))->toContain('flex h-16 items-center')
        ->and(Blade::render('<x-fltc::nav.sidebar headerHeight="sm"><x-slot:brand>B</x-slot:brand><x-fltc::nav.sidebar.link href="#">x</x-fltc::nav.sidebar.link></x-fltc::nav.sidebar>'))->toMatch('/fltc-nav-sidebar-brand flex h-12/');
});

it('pins or hides a pinnable sidebar from lg up and keeps the state', function () {
    $html = Blade::render('<x-fltc::nav.sidebar pinnable persist="app-sidebar"><x-slot:brand>B</x-slot:brand><x-fltc::nav.sidebar.link href="#">x</x-fltc::nav.sidebar.link></x-fltc::nav.sidebar>');

    expect($html)
        ->toContain("localStorage.getItem(key) === 'collapsed'")
        ->toContain("})('app-sidebar');")
        ->toContain('new MutationObserver')
        ->toContain('lg:[[data-sidebar=collapsed]_&amp;]:-translate-x-full')
        ->toContain('window.fltcSidebar.collapse()')
        ->toContain('window.fltcSidebar.pin(); open = false')
        ->toContain('lg:[[data-sidebar=collapsed]_&amp;]:block');

    expect(Blade::render('<x-fltc::nav.sidebar>x</x-fltc::nav.sidebar>'))->not->toContain('fltcSidebar')->not->toContain('data-sidebar=');
    expect(Blade::render('<x-fltc::nav.navbar.toggle pinnable />'))->toContain('lg:hidden')->toContain('lg:[[data-sidebar=collapsed]_&amp;]:inline-flex');
});

it('renders footer links in the sidebar footer', function () {
    $html = Blade::render('<x-fltc::nav.sidebar.footer :links="[\'Docs\' => \'/docs\', [\'Status\', \'https://status.example\', true]]" />');

    expect($html)->toContain('href="/docs"')->toContain('>Docs</a>')->toContain('target="_blank"')->toContain('·');
});

it('keeps scrolling breadcrumbs on one line', function () {
    $html = Blade::render('<x-fltc::nav.breadcrumbs scroll :crumbs="[[\'label\' => \'A\', \'href\' => \'/\'], [\'label\' => \'B\']]" />');

    expect($html)->toContain('flex-nowrap')->toContain('overflow-x-auto')->not->toContain('flex-wrap');
});

it('renders text links: navigate, external and underline', function () {
    expect(Blade::render('<x-fltc::link href="/a" navigate color="primary">A</x-fltc::link>'))
        ->toContain('href="/a"')->toContain('wire:navigate')->toContain('text-primary-600')->toContain('hover:underline')->toContain('fltc-link')
        ->and(Blade::render('<x-fltc::link href="https://x.test" external>X</x-fltc::link>'))
        ->toContain('target="_blank"')->toContain('rel="noopener noreferrer"')->toContain('ph-arrow-square-out')->not->toContain('wire:navigate')
        ->and(Blade::render('<x-fltc::link href="#" underline="always">U</x-fltc::link>'))->toMatch('/class="[^"]*\bunderline\b/');
});

it('opens a drawer from a button or a badge', function () {
    expect(Blade::render('<x-fltc::button drawer="notes">Notes</x-fltc::button>'))->toContain('data-fltc-drawer-trigger="notes"')
        ->and(Blade::render('<x-fltc::badge drawer="notes">3</x-fltc::badge>'))->toMatch('/<button[^>]*type="button"[^>]*data-fltc-drawer-trigger="notes"/')
        ->and(Blade::render('<x-fltc::drawer name="d" label="D">x</x-fltc::drawer>'))->toContain("closest?.('[data-fltc-drawer-trigger]')?.getAttribute('data-fltc-drawer-trigger')");
});

it('renders a page header with title, description and actions', function () {
    $html = Blade::render('<x-fltc::page-header title="Customers" description="All of them" color="primary"><x-slot:actions><x-fltc::button>New</x-fltc::button></x-slot:actions></x-fltc::page-header>');

    expect($html)->toContain('<h1')->toContain('Customers')->toContain('All of them')->toContain('fltc-page-header-actions')->toContain('fltc-color-primary');
});

it('aligns headings and subheadings', function () {
    expect(Blade::render('<x-fltc::heading align="center">T</x-fltc::heading>'))->toContain('text-center')
        ->and(Blade::render('<x-fltc::subheading align="center">S</x-fltc::subheading>'))->toContain('text-center');
});

/* ---- containers: lists, disclosure, description list, thread, options ---- */

it('renders a list with linked, highlighted and muted rows and meta/aside slots', function () {
    $html = Blade::render(<<<'BLADE'
        <x-fltc::list color="primary">
            <x-fltc::list.item href="/t/1" navigate highlight="warning" icon="lifebuoy">Login fails<x-slot:meta>#1042 · 3 days ago</x-slot:meta><x-slot:aside><x-fltc::badge>open</x-fltc::badge></x-slot:aside></x-fltc::list.item>
            <x-fltc::list.item muted>Closed one</x-fltc::list.item>
        </x-fltc::list>
        BLADE);

    expect($html)
        ->toMatch('/<ul role="list" class="fltc-list fltc-color-primary fltc-list-default divide-y/')
        ->toContain('href="/t/1"')->toContain('wire:navigate')
        ->toContain('shadow-warning-500')->toContain('fltc-list-item-highlight')
        ->toContain('fltc-list-item-meta')->toContain('#1042')->toContain('fltc-list-item-aside')
        ->toContain('opacity-60')
        ->toContain('fltc-list-item fltc-color-primary');

    expect(Blade::render('<x-fltc::list variant="inset"><x-fltc::list.item>a</x-fltc::list.item></x-fltc::list>'))
        ->not->toContain('rounded-lg border')->toContain('fltc-list-inset');
});

it('renders a tree from dotted data with copy text per leaf', function () {
    \Illuminate\Support\Facades\View::share('errors', new \Illuminate\Support\ViewErrorBag);
    $html = Blade::render('<x-fltc::tree :data="$data" dotted copy-prefix="${" copy-suffix="}" search :expand="1" color="primary" />', [
        'data' => ['zws.kfr.1.addr.sVorname' => 'Anna', 'zws.kfr.1.addr.sNachname' => 'Muster', 'akte.nummer' => '1/26'],
    ]);

    expect($html)
        ->toContain('fltc-tree')
        ->toContain('role="tree"')
        ->toContain('fltc-tree-search')
        ->toContain('wire:key="fltc-tree-')
        ->toContain('${zws.kfr.1.addr.sVorname}')
        ->toContain('Anna');
});

it('turns dotted keys into a nested tree and keeps a value that is also a branch', function () {
    $tree = \Fsteltenkamp\TwcssComponents\View\Components\Tree::undot(['a.b' => 1, 'a' => 'x', 'a.c.d' => 2]);

    expect($tree)->toBe(['a' => ['b' => 1, '' => 'x', 'c' => ['d' => 2]]]);
});

it('flattens explicit tree items depth first', function () {
    $tree = new \Fsteltenkamp\TwcssComponents\View\Components\Tree(items: [
        ['label' => 'Käufer', 'hint' => 'wiederholend', 'children' => [['label' => 'sVorname', 'copy' => '${p.addr.sVorname}']]],
        ['label' => 'Datum', 'value' => '01.12.2026'],
    ]);

    expect(array_column($tree->nodes, 'i'))->toBe(['0', '0.0', '1'])
        ->and(array_column($tree->nodes, 'd'))->toBe([0, 1, 0])
        ->and($tree->nodes[0]['n'])->toBe(1)
        ->and($tree->nodes[1]['c'])->toBe('${p.addr.sVorname}')
        ->and($tree->nodes[2]['v'])->toBe('01.12.2026');
});

it('renders a disclosure that persists and renders its content lazily', function () {
    $html = Blade::render('<x-fltc::disclosure summary="Log" persist="update-log" lazy color="primary"><pre>lines</pre></x-fltc::disclosure>');

    expect($html)
        ->toContain('<details')->toContain('<summary')->toContain('Log')
        ->toContain("key: 'fltc-disclosure:update-log'")
        ->toContain('x-on:toggle="toggled()"')
        ->toMatch('/<template x-ref="lazy">\s*<pre>lines<\/pre>/');

    expect(Blade::render('<x-fltc::disclosure summary="More" open>x</x-fltc::disclosure>'))->toMatch('/<details[^>]*\sopen\b/')->not->toContain('x-data');
});

it('renders a description list from items and children, with totals', function () {
    $html = Blade::render(<<<'BLADE'
        <x-fltc::description-list :items="['Name' => 'Ada', ['Email', 'ada@example.com', 'envelope']]">
            <x-fltc::description-list.item label="Net" numeric>100.00</x-fltc::description-list.item>
            <x-fltc::description-list.item label="Total" numeric total>119.00</x-fltc::description-list.item>
        </x-fltc::description-list>
        BLADE);

    expect($html)
        ->toContain('<dl')->toContain('grid-cols-[auto_1fr]')
        ->toMatch('/<dt[^>]*>\s*Name\s*<\/dt>\s*<dd[^>]*>\s*Ada/')
        ->toContain('ph-envelope')
        ->toContain('text-right tabular-nums')
        ->toContain('fltc-description-list-total')->toContain('border-t');

    expect(Blade::render('<x-fltc::description-list layout="inline" :items="[\'A\' => \'1\']" />'))->toContain('A:');
});

it('renders avatars with initials, pictures and presence', function () {
    expect(Blade::render('<x-fltc::avatar name="Ada Lovelace" status="online" />'))
        ->toContain('>AL<')->toContain('bg-success-500')->toContain('aria-label="Online"')->toContain('title="Ada Lovelace"')
        ->and(Blade::render('<x-fltc::avatar src="/a.png" name="Ada" shape="square" />'))->toContain('<img src="/a.png" alt="Ada"')->toContain('rounded-md');
});

it('renders a thread with own messages on the right and system events', function () {
    $html = Blade::render(<<<'BLADE'
        <x-fltc::thread ownColor="primary">
            <x-fltc::thread.message author="Support" meta="10:02">Hello</x-fltc::thread.message>
            <x-fltc::thread.event icon="check">Status changed</x-fltc::thread.event>
            <x-fltc::thread.message own author="Ada" meta="10:05">Thanks<x-slot:footer>1 attachment</x-slot:footer></x-fltc::thread.message>
        </x-fltc::thread>
        BLADE);

    expect($html)
        ->toContain('fltc-thread-message-own')->toContain('ml-auto max-w-[85%] flex-row-reverse')
        ->toContain('bg-primary-50')->toContain('bg-base-50')
        ->toContain('fltc-thread-event')->toContain('Status changed')
        ->toContain('fltc-thread-message-footer')->toContain('>A<');
});

it('collapses a card from its header and keeps the state', function () {
    $html = Blade::render('<x-fltc::card collapsible :open="false" persist="pool"><x-fltc::card.header>Pool</x-fltc::card.header><x-fltc::card.body>x</x-fltc::card.body></x-fltc::card>');

    expect($html)
        ->toContain('data-collapsed="true"')
        ->toContain("const key = 'fltc-card:pool'")
        ->toContain('[&amp;[data-collapsed=true]&gt;:not([data-card-header])]:hidden')
        ->toContain('fltc-card-toggle');

    expect(Blade::render('<x-fltc::card><x-fltc::card.header>Plain</x-fltc::card.header></x-fltc::card>'))->not->toContain('fltc-card-toggle');
});

it('draws boxes and cards as outline or flat', function () {
    expect(Blade::render('<x-fltc::container.box variant="outline" color="rose">x</x-fltc::container.box>'))
        ->toContain('rounded-md border p-4')->toContain('border-rose-200')->not->toContain('bg-white')->not->toContain('shadow-sm')
        ->and(Blade::render('<x-fltc::card variant="flat">x</x-fltc::card>'))->not->toContain('shadow-sm')->not->toMatch('/class="[^"]*\bborder(?![-\w])/');
});

it('makes a counter a pressed filter button', function () {
    $html = Blade::render('<x-fltc::counter title="Open" count="4" :active="true" wire:click="filter(\'open\')" color="warning" />');

    expect($html)->toContain('<button')->toContain('type="button"')->toContain('aria-pressed="true"')->toContain('ring-warning-500')->toContain('wire:click');
    expect(Blade::render('<x-fltc::counter title="Open" count="4" :active="false" />'))->toContain('aria-pressed="false"')->not->toContain('ring-2 ring-');
});

it('makes a table row a link', function () {
    $html = Blade::render('<x-fltc::table><x-fltc::table.row href="/tickets/7" navigate><x-fltc::table.cell>7</x-fltc::table.cell></x-fltc::table.row></x-fltc::table>');

    expect($html)
        ->toContain('data-href="/tickets/7"')->toContain('tabindex="0"')
        ->toContain('x-on:click="follow($event)"')->toContain('x-on:auxclick')
        ->toContain('window.Livewire?.navigate')->toContain('fltc-table-row-link');
});

it('gives a modal a title, a close button and a footer', function () {
    $html = Blade::render('<x-fltc::modal name="m" title="Edit ticket" description="Change the state" cancelLabel="Cancel">Body<x-slot:footer><x-fltc::button>Save</x-fltc::button></x-slot:footer></x-fltc::modal>');

    expect($html)
        ->toContain('fltc-modal-header')->toContain('Edit ticket')->toContain('Change the state')
        ->toContain('fltc-modal-close')->toContain('fltc-modal-footer')->toContain('Cancel')->toContain('Save');

    expect(Blade::render('<x-fltc::modal name="m">Body</x-fltc::modal>'))->not->toContain('fltc-modal-header')->not->toContain('fltc-modal-footer');
});

it('renders message box items, lazy accordion items and trigger badges', function () {
    expect(Blade::render('<x-fltc::messagebox title="Already reported?">Look first<x-slot:items><x-fltc::list variant="inset"><x-fltc::list.item>#1</x-fltc::list.item></x-fltc::list></x-slot:items></x-fltc::messagebox>'))
        ->toContain('fltc-messagebox-items')->toContain('fltc-list-inset');

    $accordion = Blade::render('<x-fltc::accordion><x-fltc::accordion.item title="Trace" lazy><x-slot:badges><x-fltc::badge>3</x-fltc::badge></x-slot:badges><p>heavy</p></x-fltc::accordion.item></x-fltc::accordion>');
    expect($accordion)
        ->toMatch('/<template data-accordion-lazy>\s*<p>heavy<\/p>/')
        ->toContain('fltc-accordion-item-badges')
        ->toContain("querySelector(':scope > template[data-accordion-lazy]')");
});

/* ---- media and text: lightbox, frame, code, prose, time, qr, toolbar, toasts ---- */

it('opens images of a group in the lightbox', function () {
    $html = Blade::render('<x-fltc::lightbox color="primary" />');

    expect($html)
        ->toContain('x-on:click.window="click($event)"')->toContain('x-on:fltc-lightbox.window')
        ->toContain("closest?.('[data-fltc-lightbox]')")->toContain('fltc-lightbox-overlay fltc-color-primary')
        ->toContain('download');

    $card = Blade::render('<x-fltc::file-card name="scan.png" href="/files/scan.png" lightbox="ticket" />');
    expect($card)->toContain('data-fltc-lightbox="ticket"')->toContain('data-fltc-lightbox-name="scan.png"')->toContain('cursor-zoom-in');
    expect(Blade::render('<x-fltc::file-card name="a.pdf" href="/a.pdf" lightbox="ticket" />'))->not->toContain('data-fltc-lightbox');
});

it('embeds a document in a frame with a light and a dark source', function () {
    $html = Blade::render('<x-fltc::frame src="/doc/light" srcDark="/doc/dark" title="Invoice" height="60vh" sandbox="" resizable />');

    expect($html)
        ->toContain('src="/doc/light"')->toContain('src="/doc/dark"')->toContain('dark:hidden')->toContain('dark:block')
        ->toContain('sandbox=""')->toContain('title="Invoice"')->toContain('height: 60vh;')->toContain('resize-y')
        ->toContain('x-on:load="loading = false"');

    expect(Blade::render('<x-fltc::frame srcdoc="<p>Hi</p>" />'))->toContain('srcdoc="&lt;p&gt;Hi&lt;/p&gt;"')->not->toContain('sandbox=');
});

it('renders code inline and as a block with copy, wrap and line numbers', function () {
    expect(Blade::render('<x-fltc::code inline>token_123</x-fltc::code>'))->toMatch('/<code class="[^"]*font-mono[^"]*">token_123<\/code>/');

    $block = Blade::render('<x-fltc::code language="json" :value="$v" lines maxHeight="10rem" />', ['v' => "{\n  \"a\": \"<b>\"\n}"]);
    expect($block)
        ->toContain('data-language="json"')->toContain('fltc-code-copy')->toContain('fltc-code-wrap')
        ->toContain('&lt;b&gt;')->not->toContain('<b>')
        ->toContain('counter-increment:fltc-line')->toContain('max-height: 10rem;')
        ->toContain("new CustomEvent('fltc:toast'");
});

it('styles rendered HTML with prose', function () {
    expect(Blade::render('<x-fltc::prose color="primary"><p>Hi</p></x-fltc::prose>'))
        ->toContain('[&amp;_ul]:list-disc')->toContain('[&amp;_a]:text-primary-600')->toContain('fltc-prose')->toContain('<p>Hi</p>');
});

it('renders a relative time with the exact one as tooltip', function () {
    \Illuminate\Support\Carbon::setTestNow('2026-11-25 12:00:00');
    $html = Blade::render('<x-fltc::time value="2026-11-25 11:57:00" />');

    expect($html)->toContain('datetime="2026-11-25T11:57:00')->toContain('3 minutes ago')->toMatch('/title="[^"]*2026/');
    expect(trim(Blade::render('<x-fltc::time />')))->toBe('');
    \Illuminate\Support\Carbon::setTestNow();
});

it('frames a QR code and shows a spinner while it is empty', function () {
    expect(Blade::render('<x-fltc::qr label="Scan me"><svg></svg></x-fltc::qr>'))->toContain('bg-white')->toContain('aria-label="Scan me"')->not->toContain('animate-spin')
        ->and(Blade::render('<x-fltc::qr />'))->toContain('animate-spin');
});

it('renders a toolbar that shares its button classes with scripts', function () {
    $html = Blade::render('<x-fltc::toolbar label="Format" color="primary"><x-fltc::toolbar.button icon="text-b" label="Bold" :active="true" /><x-fltc::toolbar.separator /></x-fltc::toolbar>');

    expect($html)
        ->toContain('role="toolbar"')->toContain('aria-label="Format"')
        ->toContain('data-fltc-toolbar-button-class="fltc-toolbar-button')
        ->toContain('aria-pressed="true"')->toContain('title="Bold"')->toContain('hover:bg-primary-100')
        ->toContain('fltc-toolbar-separator');
});

it('shows a toast for a window event and offers a script API', function () {
    $html = Blade::render('<x-fltc::toast.on event="profile-saved" title="Saved." />');

    expect($html)->toContain('<span')->toContain('hidden')->toContain("window.addEventListener('profile-saved'")->toContain('Saved.')->toContain('success');
    expect(Blade::render('<x-fltc::toast.container />'))->toContain('window.fltc.toast = toast')->toContain('toast.error = toast.danger');
});

it('renders spinner text, alert icons, muted text and hints', function () {
    expect(Blade::render('<x-fltc::spinner text="Loading tickets" />'))->toContain('fltc-spinner-icon')->toContain('Loading tickets')->toContain('role="status"')
        ->and(Blade::render('<x-fltc::alert icon="info">Note</x-fltc::alert>'))->toContain('fltc-alert-icon')->toContain('ph-info')
        ->and(Blade::render('<x-fltc::text muted size="xs">x</x-fltc::text>'))->toContain('text-base-500')->toContain('text-xs')
        ->and(Blade::render('<x-fltc::hint icon="info">Optional</x-fltc::hint>'))->toContain('<p')->toContain('text-xs')->toContain('Optional');
});

it('ships a base stylesheet with x-cloak and default line colours', function () {
    $css = file_get_contents(__DIR__.'/../resources/css/base.css');

    expect($css)->toContain('[x-cloak]')->toContain('@layer base')->toContain('rgb(var(--fltc-base-200))');
});

/* ---- markdown editor ---- */

it('renders a markdown editor with toolbar, shortcuts, controls and preview', function () {
    shareErrors();
    $html = Blade::render('<x-fltc::form.markdown id="body" label="Message" model="body" preview previewMethod="renderPreview" :buttons="[\'bold\', \'link\', \'nope\']"><x-slot:controls><select x-on:change="insert($event.target.value)"><option>@ada</option></select></x-slot:controls></x-fltc::form.markdown>');

    expect($html)
        ->toContain('fltc-form-markdown fltc-color-base')
        ->toContain('wire:model="body"')->toContain('id="body"')
        ->toContain("apply('bold')")->toContain("apply('link')")->not->toContain("apply('nope')")
        ->toContain('x-on:keydown.ctrl.b.prevent')->toContain('x-on:keydown.meta.k.prevent')
        ->toContain('insert($event.target.value)')
        ->toContain("this.\$wire.call('renderPreview', text)")
        ->toContain('fltc-form-markdown-preview')->toContain('x-html="html"');

    expect(Blade::render('<x-fltc::form.markdown id="b" preview />'))->toContain("new CustomEvent('fltc-markdown-preview'");
    expect(Blade::render('<x-fltc::form.markdown id="b" />'))->not->toContain('fltc-form-markdown-preview');
});

it('colours one-time-code boxes with literal classes and separators by role', function () {
    expect(Blade::render('<x-fltc::form.otp color="primary" />'))->toContain('border-primary-300')->toContain('focus:ring-primary-500')->not->toContain('{{')
        ->and(Blade::render('<x-fltc::separator color="primary" />'))->toContain('border-primary-200')->toContain('fltc-color-primary')
        ->and(Blade::render('<x-fltc::separator />'))->toContain('border-zinc-200')->not->toContain('fltc-color-');
});

it('accepts a pasted or autofilled code in the one-time-code boxes', function () {
    $html = Blade::render('<x-fltc::form.otp length="6" name="code" />');

    // maxlength="1" made the browser cut a pasted code to its first digit.
    expect($html)
        ->not->toContain('maxlength')
        ->toContain('x-on:paste.prevent="handlePaste(0, $event)"')
        ->toContain("getData('text')")
        ->toContain('this.fill(chars.length >= 6 ? 0 : i, chars)');
});

it('links the stepper panel to the neighbouring steps without host scripts', function () {
    $html = Blade::render('<x-fltc::nav.stepper :steps="[1 => \'One\', 2 => \'Two\', 3 => \'Three\']" :stepIndex="2" savebtn onclick="save()" />');

    expect($html)
        ->toContain('step=1')->toContain('step=3')
        ->toContain('onclick="save();"')
        ->toContain('type="submit"')->toContain('data-fltc-stepper-save')
        ->toContain('Back')->toContain('Next')->toContain('Step 2 / 3: Two')
        ->not->toContain('util.')->not->toContain('submit()')->not->toContain('id="');
});

it('renders a combobox with its options, the selected label and hidden inputs', function () {
    \Illuminate\Support\Facades\View::share('errors', new \Illuminate\Support\ViewErrorBag);

    $html = Blade::render('<x-fltc::form.combobox name="item" label="Item" :value="2" :options="[1 => \'Iron\', 2 => [\'label\' => \'Gold\', \'description\' => \'minecraft:gold\']]" />');

    expect($html)
        ->toContain('role="combobox"')->toContain('role="listbox"')
        ->toContain('data-label="Iron"')->toContain('data-value="2"')->toContain('minecraft:gold')
        ->toContain('fltc-form-combobox')->toContain('fltc-dropdown-menu')
        ->toContain('name="item"')
        ->toContain('\\u00222\\u0022:\\u0022Gold\\u0022');
});

it('names a multiple combobox field as a list and keeps labels of values outside the options', function () {
    \Illuminate\Support\Facades\View::share('errors', new \Illuminate\Support\ViewErrorBag);

    $html = Blade::render('<x-fltc::form.combobox name="players" multiple :value="[\'a\']" :options="[]" :selectedLabels="[\'a\' => \'Alice\']" />');

    expect($html)->toContain('name="players[]"')->toContain('aria-multiselectable="true"')->toContain('\\u0022a\\u0022:\\u0022Alice\\u0022');
});

it('binds a combobox to Livewire and lets the server search', function () {
    \Illuminate\Support\Facades\View::share('errors', new \Illuminate\Support\ViewErrorBag);

    $html = Blade::render('<x-fltc::form.combobox model="itemId" search="itemSearch" :options="[]" />');

    expect($html)
        ->toContain("\$wire.\$entangle('itemId', false)")
        ->toContain('wire:model.live.debounce.300ms="itemSearch"')
        ->not->toContain('type="hidden"');
});

it('renders a tags input with chips bound to its value', function () {
    \Illuminate\Support\Facades\View::share('errors', new \Illuminate\Support\ViewErrorBag);

    $html = Blade::render('<x-fltc::form.tags name="aliases" label="Aliases" :value="[\'gold\']" :suggestions="[\'ore\']" />');

    expect($html)
        ->toContain('fltc-form-tags')->toContain('name="aliases[]"')
        ->toContain('[\\u0022gold\\u0022]')->toContain('<datalist')->toContain('value="ore"');
});

it('renders a sortable header cell with its direction', function () {
    $sorted = Blade::render('<x-fltc::table><x-fltc::table.row><x-fltc::table.cell header sortable direction="desc" wire:click="sortBy(\'name\')">Name</x-fltc::table.cell></x-fltc::table.row></x-fltc::table>');
    $unsorted = Blade::render('<x-fltc::table><x-fltc::table.row><x-fltc::table.cell header sortable>Name</x-fltc::table.cell></x-fltc::table.row></x-fltc::table>');

    expect($sorted)->toContain('aria-sort="descending"')->toContain('fltc-table-cell-sort')->toContain('ph-caret-down')->toContain('wire:click="sortBy(')
        ->and($unsorted)->toContain('aria-sort="none"')->toContain('ph-caret-up-down')
        ->and(Blade::render('<x-fltc::table><x-fltc::table.row><x-fltc::table.cell header>Name</x-fltc::table.cell></x-fltc::table.row></x-fltc::table>'))->not->toContain('aria-sort');
});
