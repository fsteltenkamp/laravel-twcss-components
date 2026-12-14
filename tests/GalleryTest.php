<?php

/*
 * Visual gallery generator.
 *
 * This is not an assertion test — it renders representative examples of every
 * component through the REAL Blade pipeline (same service provider + @aware +
 * theming as production) and writes a browsable static page to ./gallery.html.
 *
 * Regenerate it with:
 *     ./test.sh tests/GalleryTest.php
 * then open gallery.html in a browser. It has a light/dark toggle and pulls in
 * Tailwind (Play CDN), Alpine, and the Phosphor/Material icon fonts the
 * components reference, so interactive bits (accordion, dropdowns, dark toggle)
 * work standalone.
 *
 * Each snippet renders in its own try/catch: a component that needs host-app
 * context (e.g. array-to-table's <x-icon>, or Livewire wiring) shows its error
 * inline instead of breaking the whole page.
 */

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ViewErrorBag;

/**
 * The gallery content, grouped section => [ component => [ variant, ... ] ].
 *
 * Each component renders as one full-width card; every variant inside it is a
 * [label, code, data?] triple, where `code` is rendered with
 * Blade::render($code, $data ?? []). When a component has more than one variant
 * the variant label is shown above its preview; a single-variant component
 * renders without a label.
 */
function galleryGroups(): array
{
    return [
        'Typography' => [
            'Heading' => [
                ['default', '<x-fltc::heading size="2xl">Chapter 12 — The Archive</x-fltc::heading>'],
                ['glitch (neon skin)', '<x-fltc::heading size="2xl" glitch>SYSTEM ONLINE</x-fltc::heading>'],
            ],
            'Subheading' => [
                ['default', '<x-fltc::subheading>// 42 volumes in the library</x-fltc::subheading>'],
            ],
            'Text' => [
                ['muted, sizes and hint', '<div class="space-y-1"><x-fltc::text color="base" muted size="xs">Muted extra-small remark.</x-fltc::text><x-fltc::hint color="base" icon="info">Changes are saved automatically every few seconds.</x-fltc::hint></div>'],
                ['default', '<x-fltc::text color="base">The quick brown fox jumps over the lazy dog.</x-fltc::text>'],
            ],
        ],

        'Buttons' => [
            'Button' => [
                ['solid', '<x-fltc::button color="primary">Save</x-fltc::button>'],
                ['outline', '<x-fltc::button color="primary" variant="outline">Delete</x-fltc::button>'],
                ['disabled', '<x-fltc::button color="primary" disabled>Disabled</x-fltc::button>'],
                ['ghost and link', '<x-fltc::button color="primary" variant="ghost" icon="push-pin">Pin</x-fltc::button> <x-fltc::button color="primary" variant="ghost" icon="eye-slash" square tooltip="Hide" /> <x-fltc::button color="primary" variant="link">Show the log</x-fltc::button>'],
                ['with icon', '<x-fltc::button color="primary" icon="floppy-disk">Save</x-fltc::button> <x-fltc::button color="primary" icon="arrow-right" iconPosition="after">Next</x-fltc::button> <x-fltc::button color="primary" icon="trash" />'],
                ['colour roles (follow the theme)', '<x-fltc::button color="primary">Primary</x-fltc::button> <x-fltc::button color="secondary">Secondary</x-fltc::button> <x-fltc::button color="accent">Accent</x-fltc::button> <x-fltc::button color="base">Base</x-fltc::button> <x-fltc::button color="info">Info</x-fltc::button> <x-fltc::button color="success">Success</x-fltc::button> <x-fltc::button color="warning">Warning</x-fltc::button> <x-fltc::button color="danger">Danger</x-fltc::button>'],
                // Fixed colours on purpose: they keep their colour in every theme and skin.
                ['colour themes', '<x-fltc::button color="green" icon="check">Approve</x-fltc::button> <x-fltc::button color="red" icon="x">Reject</x-fltc::button> <x-fltc::button color="green" variant="outline">Draft</x-fltc::button> <x-fltc::button color="red" variant="outline">Discard</x-fltc::button>'],
            ],
            'Button link' => [
                ['default', '<x-fltc::button.link href="#" color="primary">Go somewhere</x-fltc::button.link>'],
            ],
            'Button group' => [
                ['default', '<x-fltc::buttongroup>
    <x-fltc::button color="primary">Left</x-fltc::button>
    <x-fltc::button color="primary">Middle</x-fltc::button>
    <x-fltc::button color="primary">Right</x-fltc::button>
</x-fltc::buttongroup>'],
            ],
        ],

        'Status & Feedback' => [
            'Badge' => [
                ['themes', '<x-fltc::badge color="primary">available</x-fltc::badge> <x-fltc::badge color="primary">no stock</x-fltc::badge> <x-fltc::badge color="primary">start sale</x-fltc::badge>'],
            ],
            'Alert' => [
                ['with icon', '<x-fltc::alert color="warning" icon="warning">The contract has not been approved yet.</x-fltc::alert>'],
                ['default', '<x-fltc::alert color="base">Heads up — your trial ends soon.</x-fltc::alert>'],
            ],
            'Message box' => [
                ['with items', '<x-fltc::messagebox color="info" title="Has this been reported already?" icon="info" class="max-w-xl">
    These tickets look similar:
    <x-slot:items>
        <x-fltc::list variant="inset" color="info">
            <x-fltc::list.item href="#" icon="lifebuoy">#1042 Login fails after update<x-slot:aside><x-fltc::button variant="link" color="info">Same problem</x-fltc::button></x-slot:aside></x-fltc::list.item>
            <x-fltc::list.item href="#" icon="lifebuoy">#1057 Session expires<x-slot:aside><x-fltc::button variant="link" color="info">Same problem</x-fltc::button></x-slot:aside></x-fltc::list.item>
        </x-fltc::list>
    </x-slot:items>
</x-fltc::messagebox>'],
                ['default', '<x-fltc::messagebox color="base" title="Note">
    Selected 3 items. Choose an action below.
</x-fltc::messagebox>'],
            ],
            'Tooltip' => [
                ['default', '<x-fltc::tooltip text="More info here" color="base">Hover me</x-fltc::tooltip>'],
            ],
            'Toast' => [
                ['toast (default) — compact solid bar', '<x-fltc::toast title="File saved" color="base" message="Your changes are safe." />'],
                ['pill — lightweight bordered pill', '<x-fltc::toast variant="pill" title="File saved" color="base" />'],
                ['card — header + body', '<x-fltc::toast variant="card" color="base" title="Profile updated" message="Your changes have been saved successfully." />'],
                ['baguette — centered 80% banner', '<div class="w-full py-2"><x-fltc::toast variant="baguette" color="base" title="Deploying to production…" message="This may take a moment." /></div>'],
                ['dispatched with fltc:toast (bottom right of the page)', '<x-fltc::toast.container position="bottom-right" />
<div class="flex flex-wrap gap-2">
    <x-fltc::button color="success" x-on:click="$dispatch(\'fltc:toast\', { title: \'Saved\', message: \'Your changes are safe.\', color: \'success\', icon: \'ph ph-check\' })">toast</x-fltc::button>
    <x-fltc::button color="primary" x-on:click="$dispatch(\'fltc:toast\', { title: \'Profile updated\', message: \'Your changes have been saved.\', color: \'primary\', variant: \'card\', icon: \'ph ph-user\' })">card</x-fltc::button>
    <x-fltc::button color="danger" x-on:click="$dispatch(\'fltc:toast\', { title: \'Upload failed\', color: \'danger\', variant: \'pill\', icon: \'ph ph-warning\' })">pill</x-fltc::button>
</div>'],
            ],
            'Chips' => [
                ['link, icon and count', '<x-fltc::badge.cloud color="primary" label="Tags">
    <x-fltc::badge href="#" icon="tag" :count="12">novel</x-fltc::badge>
    <x-fltc::badge href="#" icon="tag" :count="4">romance</x-fltc::badge>
    <x-fltc::badge href="#" icon="tag" :count="31">mystery</x-fltc::badge>
</x-fltc::badge.cloud>'],
                ['toggle (facets)', '<x-fltc::badge.cloud color="primary" label="Genres">
    <x-fltc::badge variant="toggle" name="genres[]" value="scifi" checked>Sci-fi</x-fltc::badge>
    <x-fltc::badge variant="toggle" name="genres[]" value="horror">Horror</x-fltc::badge>
    <x-fltc::badge variant="toggle" name="genres[]" value="poetry" :count="3">Poetry</x-fltc::badge>
</x-fltc::badge.cloud>'],
                ['removable (✕ dispatches badge-remove)', '<div class="flex flex-wrap gap-2">
    <span x-data="{ shown: true }" x-show="shown" x-on:badge-remove="shown = false"><x-fltc::badge color="primary" removable value="draft">draft</x-fltc::badge></span>
    <span x-data="{ shown: true }" x-show="shown" x-on:badge-remove="shown = false"><x-fltc::badge color="primary" removable value="needs-edit">needs edit</x-fltc::badge></span>
    <span x-data="{ shown: true }" x-show="shown" x-on:badge-remove="shown = false"><x-fltc::badge color="primary" removable value="beta">beta</x-fltc::badge></span>
</div>'],
            ],
            'Sparkline' => [
                ['values with a gap and a threshold', '<div class="grid max-w-md gap-4">
    <x-fltc::sparkline color="primary" label="TPS" :values="[20, 19.8, 20, 19.5, null, null, 18.2, 17.9, 19.1, 20, 19.9, 20]" :threshold="18" below :max="20" />
    <x-fltc::sparkline color="primary" label="Memory" size="lg" :values="[2.1, 2.4, 2.8, 3.1, 3.6, 3.9, 4.4, 4.7]" :threshold="4.5" :max="5" />
</div>'],
            ],
            'Progress' => [
                ['single bar', '<x-fltc::progress color="primary" :value="64" label="Chapter 4 of 7" showValue class="max-w-md" />'],
                ['split with legend', '<x-fltc::progress :max="40" legend class="max-w-md">
    <x-fltc::progress.segment :value="22" color="green" label="Read" />
    <x-fltc::progress.segment :value="6" color="amber" label="Reading" />
    <x-fltc::progress.segment :value="4" color="primary" label="Want to read" />
</x-fltc::progress>'],
                ['meter (ok / warning / over limit)', '<div class="max-w-md space-y-4">
    <x-fltc::progress variant="meter" color="primary" label="Storage" :value="1.2" :max="5" unit="GB" />
    <x-fltc::progress variant="meter" color="primary" label="Storage" :value="4.3" :max="5" unit="GB" />
    <x-fltc::progress variant="meter" color="primary" label="Storage" :value="5.4" :max="5" unit="GB" />
</div>'],
            ],
            'Star rating' => [
                ['half stars', '<span class="inline-flex flex-col gap-2"><x-fltc::rating color="primary" value="3.5" showValue /><x-fltc::rating color="primary" value="4.8" size="lg" /><x-fltc::rating color="primary" value="1" size="sm" /></span>'],
            ],
            'Save status' => [
                ['driven from Alpine', '<div x-data="{ status: \'saved\' }" class="flex flex-wrap items-center gap-3">
    <x-fltc::status state="saved" x-bind:data-state="status" />
    <x-fltc::segmented color="primary" value="saved" label="State" x-model="status">
        <x-fltc::segmented.option value="live" label="live" />
        <x-fltc::segmented.option value="unsaved" label="unsaved" />
        <x-fltc::segmented.option value="saving" label="saving" />
        <x-fltc::segmented.option value="saved" label="saved" />
        <x-fltc::segmented.option value="error" label="error" />
    </x-fltc::segmented>
</div>'],
                ['color="primary" for every state', '<x-fltc::status color="primary" state="unsaved" />'],
            ],
            'Empty state' => [
                ['bordered with actions', '<x-fltc::empty color="base" icon="books" title="No stories yet" bordered>
    Your library is empty. Start writing or import a manuscript.
    <x-slot:actions>
        <x-fltc::button color="primary" icon="plus">New story</x-fltc::button>
        <x-fltc::button color="primary" variant="outline" icon="upload-simple">Import</x-fltc::button>
    </x-slot:actions>
</x-fltc::empty>'],
            ],
            'Error panel' => [
                ['messagebox variant="error"', '<x-fltc::messagebox variant="error" class="max-w-xl">
    We could not load your chapters. Check your connection and try again.
    <x-slot:details summary="Technical details">GET /api/chapters → 503 Service Unavailable
request id 7f3a9c</x-slot:details>
    <x-slot:actions><x-fltc::button color="red" icon="arrow-clockwise">Retry</x-fltc::button></x-slot:actions>
</x-fltc::messagebox>'],
            ],
        ],

        'Cards' => [
            'Card' => [
                ['collapsible (click the header; remembered)', '<x-fltc::card color="primary" class="max-w-sm" collapsible persist="gallery-pool">
    <x-fltc::card.header>Ticket pool <x-fltc::badge color="primary">4</x-fltc::badge></x-fltc::card.header>
    <x-fltc::card.body class="p-4">Unassigned tickets would be listed here.</x-fltc::card.body>
</x-fltc::card>'],
                ['sections (header / body / footer)', '<x-fltc::card color="base" class="max-w-sm">
    <x-fltc::card.header class="px-4 py-3 font-semibold border-b border-base-200 dark:border-base-700">Project</x-fltc::card.header>
    <x-fltc::card.body class="p-4">Body content goes here, inheriting the card theme.</x-fltc::card.body>
    <x-fltc::card.footer class="px-4 py-3 border-t border-base-200 dark:border-base-700 text-sm">Updated just now</x-fltc::card.footer>
</x-fltc::card>'],
                ['themed (emerald)', '<x-fltc::card color="base" class="max-w-sm">
    <x-fltc::card.header class="px-4 py-3 font-semibold border-b border-base-200 dark:border-base-900">Deployment</x-fltc::card.header>
    <x-fltc::card.body class="p-4">Sections inherit the card theme automatically.</x-fltc::card.body>
</x-fltc::card>'],
                // Fixed colours on purpose, like the button demo.
                ['colour themes', '<div class="grid gap-4 sm:grid-cols-2"><x-fltc::card color="green">
    <x-fltc::card.header class="px-4 py-3 font-semibold">Paid</x-fltc::card.header>
    <x-fltc::card.body class="p-4 space-y-3"><p>A green card.</p><x-fltc::button color="primary">Skin button</x-fltc::button></x-fltc::card.body>
</x-fltc::card><x-fltc::card color="red">
    <x-fltc::card.header class="px-4 py-3 font-semibold">Overdue</x-fltc::card.header>
    <x-fltc::card.body class="p-4 space-y-3"><p>A red card.</p><x-fltc::button color="red" variant="outline">Remind</x-fltc::button></x-fltc::card.body>
</x-fltc::card></div>'],
            ],
            'Card content' => [
                ['header + body only', '<x-fltc::card color="base" class="max-w-sm">
    <x-fltc::card.header class="px-4 py-3 font-semibold border-b border-base-200 dark:border-base-900">Summary</x-fltc::card.header>
    <x-fltc::card.body class="p-4">Just a header and a body — no footer.</x-fltc::card.body>
</x-fltc::card>'],
                ['rows — default table', cardRowsExample(false)],
                ['rows — floating', cardRowsExample(true)],
            ],
        ],

        'Counters' => [
            'Counter' => [
                ['filter buttons (pressed / not pressed)', '<div class="flex flex-wrap gap-3"><x-fltc::counter color="warning" title="Open" count="12" :active="true" class="w-40" /><x-fltc::counter color="success" title="Done" count="48" :active="false" class="w-40" /></div>'],
                ['default', '<x-fltc::counter color="primary" title="Users" count="1,204" description="active this week" icon="ph ph-users" class="max-w-xs" />'],
                ['linked', '<x-fltc::counter color="primary" title="Revenue" count="€48k" description="this month" icon="ph ph-currency-eur" link="#" class="max-w-xs" />'],
            ],
        ],

        'Accordion' => [
            'Accordion' => [
                ['lazy item with badges in the trigger', '<x-fltc::accordion color="base" class="max-w-md">
    <x-fltc::accordion.item title="Occurrence 2026-11-24 10:02" lazy>
        <x-slot:badges><x-fltc::badge color="danger">500</x-fltc::badge><x-fltc::badge>×3</x-fltc::badge></x-slot:badges>
        Rendered into the page only when opened.
    </x-fltc::accordion.item>
</x-fltc::accordion>'],
                ['default', '<x-fltc::accordion color="base" class="max-w-md">
    <x-fltc::accordion.item title="First section" subtext="open by default">Content of the first item.</x-fltc::accordion.item>
    <x-fltc::accordion.item title="Second section">Content of the second item.</x-fltc::accordion.item>
</x-fltc::accordion>'],
            ],
        ],

        'Tables' => [
            'Table' => [
                ['clickable rows (click, Ctrl/⌘ or middle click, Enter)', '<x-fltc::table color="base"><x-fltc::table.head><x-fltc::table.row><x-fltc::table.cell>#</x-fltc::table.cell><x-fltc::table.cell>Subject</x-fltc::table.cell></x-fltc::table.row></x-fltc::table.head><x-fltc::table.row href="#row-1"><x-fltc::table.cell>1</x-fltc::table.cell><x-fltc::table.cell>Login fails <x-fltc::link href="#other" color="primary">(own link)</x-fltc::link></x-fltc::table.cell></x-fltc::table.row><x-fltc::table.row href="#row-2"><x-fltc::table.cell>2</x-fltc::table.cell><x-fltc::table.cell>Export broken</x-fltc::table.cell></x-fltc::table.row></x-fltc::table>'],
                ['default (bordered grid)', tableExample(false)],
                ['floating', tableExample(true)],
                ['stacked into cards (narrow the window below md)', stackedTableExample()],
                ['with form controls', '<x-fltc::table color="base" class="max-w-2xl">
    <x-fltc::table.head>
        <x-fltc::table.row>
            <x-fltc::table.cell as="th">Item</x-fltc::table.cell>
            <x-fltc::table.cell as="th">Qty</x-fltc::table.cell>
            <x-fltc::table.cell as="th">Unit</x-fltc::table.cell>
            <x-fltc::table.cell as="th"></x-fltc::table.cell>
        </x-fltc::table.row>
    </x-fltc::table.head>
    <x-fltc::table.row>
        <x-fltc::table.cell><x-fltc::form.input.text color="base" id="gallery-row-1" value="Consulting" /></x-fltc::table.cell>
        <x-fltc::table.cell><x-fltc::form.input.number color="base" id="gallery-qty-1" value="3" /></x-fltc::table.cell>
        <x-fltc::table.cell><x-fltc::form.input.select color="base" id="gallery-unit-1"><option value="h">hours</option><option value="d">days</option></x-fltc::form.input.select></x-fltc::table.cell>
        <x-fltc::table.cell><x-fltc::button color="red" icon="trash" /></x-fltc::table.cell>
    </x-fltc::table.row>
    <x-fltc::table.row>
        <x-fltc::table.cell><x-fltc::form.input.text color="base" id="gallery-row-2" value="Travel" /></x-fltc::table.cell>
        <x-fltc::table.cell><x-fltc::form.input.number color="base" id="gallery-qty-2" value="1" /></x-fltc::table.cell>
        <x-fltc::table.cell><x-fltc::form.input.select color="base" id="gallery-unit-2"><option value="h">hours</option><option value="d">days</option></x-fltc::form.input.select></x-fltc::table.cell>
        <x-fltc::table.cell><x-fltc::button color="green" icon="plus" /></x-fltc::table.cell>
    </x-fltc::table.row>
</x-fltc::table>'],
            ],
        ],

        'Data table' => [
            'Data table' => [
                ['toolbar, rows, pagination (narrow the window below md for cards)', dataTableExample(false)],
                ['empty', dataTableExample(true)],
            ],
        ],

        'Forms' => [
            'Text input' => [
                ['default', '<x-fltc::form.input.text color="base" label="Name" placeholder="Jane Doe" icon="user" class="max-w-sm" />'],
            ],
            'Email input' => [
                ['default', '<x-fltc::form.input.email color="base" label="Email" placeholder="you@example.com" icon="envelope" class="max-w-sm" />'],
            ],
            'Password input' => [
                ['default', '<x-fltc::form.input.password color="base" label="Password" placeholder="••••••••" class="max-w-sm" />'],
            ],
            'Select' => [
                ['default', '<x-fltc::form.input.select color="base" label="Country" placeholder="Choose…" class="max-w-sm">
    <option value="de">Germany</option>
    <option value="us">United States</option>
</x-fltc::form.input.select>'],
            ],
            'Combobox' => [
                ['single, searchable', '<x-fltc::form.combobox color="base" label="Item" placeholder="Choose an item…" :value="2" :options="[1 => \'Iron ingot\', 2 => \'Gold ingot\', 3 => [\'label\' => \'Diamond\', \'description\' => \'minecraft:diamond\']]" clearable wrapperClass="max-w-sm" />'],
                ['multiple', '<x-fltc::form.combobox color="primary" label="Servers" placeholder="All servers" multiple :value="[\'eu-1\', \'eu-2\']" :options="[\'eu-1\' => \'EU-1\', \'eu-2\' => \'EU-2\', \'eu-b-1\' => \'EU-B-1\']" wrapperClass="max-w-sm" />'],
            ],
            'Tags input' => [
                ['default', '<x-fltc::form.tags color="base" label="Aliases" placeholder="Add an alias…" :value="[\'gold\', \'ingot\']" :suggestions="[\'metal\', \'ore\']" wrapperClass="max-w-sm" />'],
            ],
            'Number input' => [
                ['min / max / step', '<x-fltc::form.input.number color="base" label="Quantity" min="0" max="10" step="1" value="3" icon="hash" class="max-w-sm" />'],
            ],
            'Date, time and datetime' => [
                ['date', '<x-fltc::form.input.date color="base" label="Due on" class="max-w-sm" />'],
                ['time', '<x-fltc::form.input.time color="base" label="Reminder at" class="max-w-sm" />'],
                ['datetime', '<x-fltc::form.input.datetime color="base" label="Starts at" class="max-w-sm" />'],
            ],
            'File input' => [
                ['single', '<x-fltc::form.input.file color="base" label="Avatar" accept="image/*" wrapperClass="max-w-sm" />'],
                ['multiple', '<x-fltc::form.input.file color="base" label="Attachments" name="files[]" multiple wrapperClass="max-w-sm" />'],
            ],
            'Inline fields (filter bar)' => [
                ['flex items-end', '<div class="flex flex-wrap items-end gap-3">
    <x-fltc::form.input.text color="base" label="Search" placeholder="Name or email" icon="magnifying-glass" inline wrapperClass="w-64" />
    <x-fltc::form.input.select color="base" label="Status" inline wrapperClass="w-40"><option>Active</option><option>Archived</option></x-fltc::form.input.select>
    <x-fltc::form.input.date color="base" label="Since" inline wrapperClass="w-44" />
    <x-fltc::button color="primary" icon="funnel">Filter</x-fltc::button>
</div>'],
            ],
            'Radio cards' => [
                ['variant cards', '<x-fltc::form.radio.group name="g-plan" label="Ticket" variant="cards" color="primary" value="b" horizontal>
    <x-fltc::form.radio value="a" label="#1042 Login fails" description="Opened 3 days ago" />
    <x-fltc::form.radio value="b" label="#1057 Export broken" description="Opened yesterday" />
    <x-fltc::form.radio value="c" label="New ticket" description="Report it separately" />
</x-fltc::form.radio.group>'],
            ],
            'Radio group' => [
                ['vertical', '<x-fltc::form.radio.group color="primary" name="gallery-plan" label="Plan" value="pro" required>
    <x-fltc::form.radio value="free" label="Free" />
    <x-fltc::form.radio value="pro" label="Pro" />
    <x-fltc::form.radio value="team" label="Team" disabled />
</x-fltc::form.radio.group>'],
                ['horizontal', '<x-fltc::form.radio.group color="primary" name="gallery-size" label="Size" value="m" horizontal>
    <x-fltc::form.radio value="s" label="Small" />
    <x-fltc::form.radio value="m" label="Medium" />
    <x-fltc::form.radio value="l" label="Large" />
</x-fltc::form.radio.group>'],
            ],
            'Textarea' => [
                ['default', '<x-fltc::form.textarea color="base" label="Notes" rows="3" placeholder="Write something…" class="max-w-sm" />'],
            ],
            'Checkbox' => [
                ['default', '<x-fltc::form.checkbox label="I agree to the terms" color="primary" />'],
                ['toggle', '<x-fltc::form.checkbox variant="toggle" label="Email notifications" color="primary" colorOff="base" checked />'],
                ['toggle with icons', '<x-fltc::form.checkbox variant="toggle" size="lg" label="Dark mode" color="primary" colorOff="base" iconChecked="ph ph-moon" iconUnchecked="ph ph-sun" />'],
                ['lever (icons beside the track)', '<x-fltc::form.checkbox variant="toggle" label="Ready for review" color="success" colorOff="danger" iconOff="x" iconOn="check" iconChecked="" iconUnchecked="" />'],
            ],
            'Field options' => [
                ['aside, note toggle and explicit error', '<x-fltc::form.input.text id="g-iban" label="IBAN" color="primary" note="22 characters, without spaces." noteToggle error="Checksum does not match" errorIcon="warning-circle" value="DE00 1234">
    <x-slot:aside><x-fltc::icon name="check" /> saved 12:03</x-slot:aside>
</x-fltc::form.input.text>'],
                ['compact (size sm) with suggestions', '<div class="flex flex-wrap items-end gap-2"><x-fltc::form.input.text id="g-key" size="sm" inline mono placeholder="placeholder key" color="primary" :suggestions="[\'customer.name\', \'customer.iban\', \'order.date\']" /><x-fltc::form.input.date id="g-d" size="sm" inline color="primary" /><x-fltc::form.input.select id="g-s" size="sm" inline color="primary"><option>Draft</option><option>Sent</option></x-fltc::form.input.select></div>'],
                ['stand-alone error', '<x-fltc::form.error icon="warning">Pick at least one participant.</x-fltc::form.error>'],
            ],
            'Date range' => [
                ['with presets', '<x-fltc::form.daterange color="primary" inline />'],
            ],
            'Markdown editor' => [
                ['toolbar, shortcuts, mention control and preview (the gallery answers the preview event)', '<div class="max-w-2xl" x-data x-on:fltc-markdown-preview.window="$event.detail.render(\'<p>\' + Object.assign(document.createElement(\'div\'), { textContent: $event.detail.value }).innerHTML.replace(/\\*\\*(.+?)\\*\\*/g, \'<strong>$1</strong>\') + \'</p>\')">
    <x-fltc::form.markdown id="g-md" label="Reply" color="primary" preview rows="5" placeholder="Write a reply… (Ctrl+B for bold)" :buttons="[\'bold\', \'italic\', \'code\', \'link\', \'ul\', \'ol\', \'quote\']">
        <x-slot:controls><select class="h-8 rounded border border-current/20 bg-transparent px-1 text-sm" x-on:change="insert(\'@\' + $event.target.value + \' \'); $event.target.value = \'\'"><option value="">@ Mention…</option><option>ada</option><option>grace</option></select></x-slot:controls>
    </x-fltc::form.markdown>
</div>'],
            ],
            'Label' => [
                ['default', '<x-fltc::form.label color="base" for="x" required description="Shown to other members">Display name</x-fltc::form.label>'],
            ],
            'Field wrapper' => [
                ['custom control with note', '<x-fltc::form.field color="base" label="Accent colour" note="Used for your profile header." for="gallery-colour" class="max-w-sm">
    <input id="gallery-colour" type="color" value="#f472b6" class="h-10 w-20 cursor-pointer rounded border" />
</x-fltc::form.field>'],
                ['input with note', '<x-fltc::form.input.email color="base" label="Email" note="We never share it." icon="envelope" class="max-w-sm" />'],
            ],
            'Settings section' => [
                ['split', '<x-fltc::form.section color="base" title="Profile" hint="Shown on your public page." split>
    <x-fltc::form.input.text color="base" label="Display name" value="Jane Doe" />
    <x-fltc::form.textarea color="base" label="Bio" rows="2" />
    <x-slot:actions><x-fltc::button color="primary">Save</x-fltc::button></x-slot:actions>
</x-fltc::form.section>
<x-fltc::form.section color="base" title="Notifications" hint="What we email you about." split>
    <x-fltc::form.checkbox color="primary" label="New followers" checked />
</x-fltc::form.section>'],
            ],
            'Star rating input' => [
                ['click / arrow keys', '<x-fltc::form.rating color="primary" name="gallery-score" label="Your rating" :value="3" note="Click the chosen star again to clear it." />'],
            ],
            'Checklist' => [
                ['default', '<x-fltc::form.checklist :items="$items" color="primary" showProgress />', ['items' => [
                    ['label' => 'Create account', 'status' => 'completed'],
                    ['label' => 'Verify email', 'status' => 'inProgress'],
                    ['label' => 'Add payment', 'status' => 'pending'],
                ]]],
            ],
        ],

        'Navigation' => [
            'Nav link' => [
                ['default', '<x-fltc::nav.link href="#" color="base">Dashboard</x-fltc::nav.link>'],
            ],
            'Text link' => [
                ['in text, external, always underlined', '<p class="text-sm">See <x-fltc::link href="#" color="primary">the contract</x-fltc::link>, the <x-fltc::link href="https://example.com" external color="primary">documentation</x-fltc::link> or <x-fltc::link href="#" underline="always" color="primary" icon="file-pdf">the PDF</x-fltc::link>.</p>'],
            ],
            'Page header' => [
                ['title, description, actions', '<x-fltc::page-header title="Customers" description="Everyone with an active contract." color="primary" divided>
    <x-slot:actions>
        <x-fltc::button color="base" variant="outline" icon="download-simple">Export</x-fltc::button>
        <x-fltc::button color="primary" icon="plus">New customer</x-fltc::button>
    </x-slot:actions>
</x-fltc::page-header>'],
            ],
            'Breadcrumbs' => [
                ['default', '<x-fltc::nav.breadcrumbs :crumbs="$crumbs" color="base" />', ['crumbs' => [
                    ['label' => 'Home', 'href' => '#'],
                    ['label' => 'Library', 'href' => '#'],
                    ['label' => 'Data', 'href' => null],
                ]]],
                ['scroll (one line, scrolls sideways)', '<div class="max-w-xs rounded border p-1"><x-fltc::nav.breadcrumbs :crumbs="$crumbs" color="base" scroll containerClass="w-full" /></div>', ['crumbs' => [
                    ['label' => 'Dashboard', 'href' => '#'],
                    ['label' => 'Customers', 'href' => '#'],
                    ['label' => 'Müller GmbH', 'href' => '#'],
                    ['label' => 'Contracts', 'href' => '#'],
                    ['label' => 'Purchase agreement 2026', 'href' => null],
                ]]],
            ],
            'Segmented toggle' => [
                ['icons and labels', '<div x-data="{ layout: \'card\' }" class="space-y-2">
    <x-fltc::segmented color="primary" name="layout" value="card" label="Layout" x-model="layout">
        <x-fltc::segmented.option value="card" icon="squares-four" label="Card" />
        <x-fltc::segmented.option value="compact" icon="rows" label="Compact" />
        <x-fltc::segmented.option value="list" icon="list" label="List" />
    </x-fltc::segmented>
    <x-fltc::text color="base" class="block text-xs">x-model value: <code x-text="layout"></code></x-fltc::text>
</div>'],
            ],
            'Tabs' => [
                ['panels', '<x-fltc::tabs color="primary" active="profile" class="max-w-xl">
    <x-slot:list>
        <x-fltc::tabs.tab name="profile" icon="user">Profile</x-fltc::tabs.tab>
        <x-fltc::tabs.tab name="security" icon="lock">Security</x-fltc::tabs.tab>
        <x-fltc::tabs.tab name="billing" disabled>Billing</x-fltc::tabs.tab>
    </x-slot:list>
    <x-fltc::tabs.panel name="profile">Profile panel.</x-fltc::tabs.panel>
    <x-fltc::tabs.panel name="security">Security panel.</x-fltc::tabs.panel>
    <x-fltc::tabs.panel name="billing">Billing panel.</x-fltc::tabs.panel>
</x-fltc::tabs>'],
                ['links', '<x-fltc::tabs color="primary" class="max-w-xl">
    <x-slot:list>
        <x-fltc::tabs.tab href="#" current>Overview</x-fltc::tabs.tab>
        <x-fltc::tabs.tab href="#">Activity</x-fltc::tabs.tab>
    </x-slot:list>
</x-fltc::tabs>'],
            ],
            'Pagination' => [
                ['paginator (links + summary)', '<x-fltc::nav.pagination :paginator="$paginator" color="primary" />', ['paginator' => new \Illuminate\Pagination\LengthAwarePaginator(range(31, 40), 157, 10, 4, ['path' => '#'])]],
                ['integers (Livewire gotoPage)', '<x-fltc::nav.pagination color="primary" :currentPage="2" :totalPages="5" :start="1" :end="5" />'],
            ],
            'Stepper' => [
                ['default', '<x-fltc::nav.stepper :steps="$steps" :stepIndex="2" color="primary" />', ['steps' => [
                    ['label' => 'Cart'], ['label' => 'Shipping'], ['label' => 'Payment'],
                ]]],
            ],
            'Navbar' => [
                ['default', navbarExample()],
                ['footer (stickyBottom)', navbarFooterExample()],
            ],
            'Sidebar' => [
                ['default', sidebarExample()],
                ['pinnable, with a compact navbar (from lg up: hide it with the button in its head, bring it back with the navbar toggle)', pinnableSidebarExample()],
            ],
        ],

        'Lists & Details' => [
            'List' => [
                ['linked rows, highlight, muted, meta and aside', '<x-fltc::list color="base" class="max-w-xl">
    <x-fltc::list.item href="#" icon="lifebuoy" highlight="warning">Login fails after update<x-slot:meta>#1042 · waiting for you · 3 days ago</x-slot:meta><x-slot:aside><x-fltc::badge color="warning">waiting</x-fltc::badge></x-slot:aside></x-fltc::list.item>
    <x-fltc::list.item href="#" icon="lifebuoy">Export broken<x-slot:meta>#1057 · yesterday</x-slot:meta><x-slot:aside><x-fltc::badge color="info">open</x-fltc::badge></x-slot:aside></x-fltc::list.item>
    <x-fltc::list.item href="#" icon="lifebuoy" muted>Typo in footer<x-slot:meta>#998 · closed</x-slot:meta></x-fltc::list.item>
</x-fltc::list>'],
            ],
            'Disclosure' => [
                ['bordered and plain', '<div class="max-w-xl space-y-3"><x-fltc::disclosure summary="Update log" color="base" persist="gallery-log"><pre class="text-xs">10:02 pulled 3 files\n10:03 cleared caches</pre><x-slot:aside><x-fltc::badge color="success">ok</x-fltc::badge></x-slot:aside></x-fltc::disclosure><x-fltc::disclosure summary="Advanced options" variant="plain" color="base">Hidden until opened.</x-fltc::disclosure></div>'],
            ],
            'Tree' => [
                ['dotted data with search and copy', '<x-fltc::tree color="base" class="max-w-xl" search :expand="1" max-height="20rem" dotted copy-prefix="${" copy-suffix="}" :data="[\'akte.nummer\' => \'12/26\', \'akte.kurzbez\' => \'Müller ./. Schmidt\', \'zws.kfr.1.addr.sVorname\' => \'Anna\', \'zws.kfr.1.addr.sNachname\' => \'Müller\', \'zws.kfr.2.addr.sVorname\' => \'Bernd\', \'zws.kfr.2.addr.sNachname\' => \'Müller\', \'kp.preis\' => \'350000\', \'kp.dtff\' => \'\']" />'],
                ['explicit items with hints', '<x-fltc::tree color="primary" class="max-w-xl" :items="[[\'label\' => \'Käufer\', \'hint\' => \'repeating\', \'copy\' => \'?{foreach p in zws.kfr}\', \'children\' => [[\'label\' => \'First name\', \'copy\' => \'${p.addr.sVorname}\'], [\'label\' => \'Last name\', \'copy\' => \'${p.addr.sNachname}\']]], [\'label\' => \'Today\', \'value\' => \'01.12.2026\', \'copy\' => \'${datum.heute.kurz}\']]" />'],
            ],
            'Description list' => [
                ['grid with numbers and a total', '<x-fltc::description-list color="base" class="max-w-sm" :items="[\'Customer\' => \'Müller GmbH\', [\'Email\', \'info@mueller.example\', \'envelope\']]">
    <x-fltc::description-list.item label="Net" numeric>1,000.00 €</x-fltc::description-list.item>
    <x-fltc::description-list.item label="VAT 19 %" numeric>190.00 €</x-fltc::description-list.item>
    <x-fltc::description-list.item label="Total" numeric total>1,190.00 €</x-fltc::description-list.item>
</x-fltc::description-list>'],
                ['stacked and inline', '<div class="space-y-4"><x-fltc::description-list layout="stacked" color="base" :items="[\'Opened\' => \'24.11.2026\', \'Assignee\' => \'Ada\']" /><x-fltc::description-list layout="inline" size="xs" color="base" :items="[\'Version\' => \'4.2.1\', \'Build\' => \'1729\']" /></div>'],
            ],
            'Avatar' => [
                ['initials, icon, picture, presence', '<div class="flex items-center gap-3"><x-fltc::avatar name="Ada Lovelace" status="online" color="primary" /><x-fltc::avatar name="Grace Hopper" status="away" size="lg" color="base" /><x-fltc::avatar icon="robot" status="busy" color="base" /><x-fltc::avatar src="https://picsum.photos/seed/avatar/80/80" name="Alan" status="offline" shape="square" size="xl" /></div>'],
            ],
            'Thread' => [
                ['conversation with system lines', '<x-fltc::thread color="base" ownColor="primary" class="max-w-2xl">
    <x-fltc::thread.message author="Grace Hopper" meta="24.11. 10:02">The export stops at 50 rows.</x-fltc::thread.message>
    <x-fltc::thread.event icon="user-switch" meta="10:04">Assigned to Ada</x-fltc::thread.event>
    <x-fltc::thread.message own author="Ada Lovelace" meta="24.11. 10:15">Fixed in 4.2.1 — please try again.<x-slot:footer><x-fltc::icon name="paperclip" /> changelog.pdf</x-slot:footer></x-fltc::thread.message>
</x-fltc::thread>'],
            ],
        ],

        'Media' => [
            'Cover' => [
                ['ratios and sizes', '<span class="flex flex-wrap items-end gap-4">
    <x-fltc::cover color="base" src="https://picsum.photos/seed/cover/300/450" alt="A cover" size="md" />
    <x-fltc::cover color="base" src="https://picsum.photos/seed/square/300/300" ratio="1/1" size="sm" />
    <x-fltc::cover color="base" src="https://picsum.photos/seed/wide/480/270" ratio="16/9" size="md" />
    <x-fltc::cover color="base" size="thumb" />
    <x-fltc::cover color="base" size="thumb-sm" fallback="" />
</span>'],
                ['broken src falls back', '<x-fltc::cover color="base" src="https://example.invalid/missing.jpg" alt="Missing" size="sm" fallback="NOT FOUND" fallbackIcon="image-broken" />'],
            ],
            'Media card' => [
                ['layouts (switch with the segmented control)', '<div x-data="{ layout: \'card\' }" class="w-full space-y-4">
    <x-fltc::segmented color="primary" value="card" label="Layout" x-model="layout">
        <x-fltc::segmented.option value="card" icon="squares-four" label="Card" />
        <x-fltc::segmented.option value="compact" icon="rows" label="Compact" />
        <x-fltc::segmented.option value="list" icon="list" label="List" />
    </x-fltc::segmented>
    <div class="grid gap-4" x-bind:class="layout === \'card\' ? \'grid-cols-2 sm:grid-cols-3\' : \'grid-cols-1\'">
    <x-fltc::media-card color="base" href="#" x-bind:data-layout="layout">
        <x-slot:cover><x-fltc::cover color="base" src="https://picsum.photos/seed/tower/300/450" alt="The Glass Tower" /></x-slot:cover>
        <x-slot:title>The Glass Tower</x-slot:title>
        <x-slot:meta>M. Ellery · 2021</x-slot:meta>
        <x-slot:badges><x-fltc::badge color="primary">novel</x-fltc::badge><x-fltc::badge color="primary">series</x-fltc::badge></x-slot:badges>
        <x-slot:footer><span class="flex flex-col gap-2"><x-fltc::rating color="primary" value="4.5" size="sm" showValue /><x-fltc::progress color="primary" :value="72" size="sm" /></span></x-slot:footer>
        <x-slot:actions><x-fltc::button color="primary" variant="outline" icon="bookmark-simple" aria-label="Bookmark" /></x-slot:actions>
    </x-fltc::media-card>
    <x-fltc::media-card color="base" href="#" x-bind:data-layout="layout">
        <x-slot:cover><x-fltc::cover color="base" src="https://picsum.photos/seed/moors/300/450" alt="Wind over the Moors" /></x-slot:cover>
        <x-slot:title>Wind over the Moors</x-slot:title>
        <x-slot:meta>J. Ashby · 2019</x-slot:meta>
        <x-slot:badges><x-fltc::badge color="primary">novel</x-fltc::badge><x-fltc::badge color="primary">series</x-fltc::badge></x-slot:badges>
        <x-slot:footer><span class="flex flex-col gap-2"><x-fltc::rating color="primary" value="3.5" size="sm" showValue /><x-fltc::progress color="primary" :value="15" size="sm" /></span></x-slot:footer>
        <x-slot:actions><x-fltc::button color="primary" variant="outline" icon="bookmark-simple" aria-label="Bookmark" /></x-slot:actions>
    </x-fltc::media-card>
    <x-fltc::media-card color="base" href="#" x-bind:data-layout="layout">
        <x-slot:cover><x-fltc::cover color="base" src="https://picsum.photos/seed/forge/300/450" alt="Forge of Ages" /></x-slot:cover>
        <x-slot:title>Forge of Ages</x-slot:title>
        <x-slot:meta>K. Varga · 2024</x-slot:meta>
        <x-slot:badges><x-fltc::badge color="primary">novel</x-fltc::badge><x-fltc::badge color="primary">series</x-fltc::badge></x-slot:badges>
        <x-slot:footer><span class="flex flex-col gap-2"><x-fltc::rating color="primary" value="5" size="sm" showValue /><x-fltc::progress color="primary" :value="100" size="sm" /></span></x-slot:footer>
        <x-slot:actions><x-fltc::button color="primary" variant="outline" icon="bookmark-simple" aria-label="Bookmark" /></x-slot:actions>
    </x-fltc::media-card>
    </div>
</div>'],
            ],
            'Action bar' => [
                ['draft bar', '<x-fltc::action-bar color="base" title="Unpublished draft" icon="pencil-simple" class="w-full">
    Only you and your beta readers can see this chapter.
    <x-slot:actions>
        <x-fltc::button color="primary" icon="paper-plane-tilt">Publish</x-fltc::button>
        <x-fltc::button color="primary" variant="outline">Discard</x-fltc::button>
    </x-slot:actions>
</x-fltc::action-bar>'],
                ['quiet', '<x-fltc::action-bar color="base" quiet title="3 chapters selected" icon="check-square" class="w-full">
    <x-slot:actions><x-fltc::button color="primary" variant="outline" icon="trash">Delete</x-fltc::button></x-slot:actions>
</x-fltc::action-bar>'],
            ],
        ],

        'Reveal & Context' => [
            'Spoiler' => [
                ['inline: click / hover', '<p class="max-w-xl text-sm text-base-700 dark:text-base-300">In the last chapter <x-fltc::spoiler color="base">the captain was the traitor all along</x-fltc::spoiler>, and on hover: <x-fltc::spoiler color="base" reveal="hover">the ship never left port</x-fltc::spoiler>.</p>'],
                ['gate', '<x-fltc::spoiler variant="gate" color="base" title="Spoilers for book 3" class="max-w-xl">
    <div class="space-y-2 p-6 text-sm text-base-700 dark:text-base-300"><p>The tower falls in chapter nine. Mira survives, but loses her sight; the order disbands and the last chapters follow Tomas alone through the moors.</p><p>The epilogue is set twenty years later.</p></div>
</x-fltc::spoiler>'],
                ['gate with own slots (puzzle answer)', '<x-fltc::spoiler variant="gate" color="base" title="The answer" class="max-w-xl">
    <div class="p-6 text-sm text-base-700 dark:text-base-300">The more you take, the more you leave behind: footsteps.</div>
    <x-slot:message>Have a go at the riddle before you look.</x-slot:message>
    <x-slot:button><x-fltc::button color="primary" icon="lightbulb" x-on:click="reveal()">Show the answer</x-fltc::button></x-slot:button>
</x-fltc::spoiler>'],
            ],
            'Info card' => [
                ['hover for the preview, click for the card', '<p class="max-w-xl text-sm leading-relaxed text-base-700 dark:text-base-300">At dawn
    <x-fltc::infocard color="base" title="Mira Valen" icon="user" image="https://picsum.photos/seed/mira/600/300" href="#">
        <x-slot:trigger>Mira</x-slot:trigger>
        Cartographer of the Glass Tower, last of the old order. Appears in books 1–3.
        <x-slot:actions><x-fltc::button color="primary" variant="outline" icon="star">Follow</x-fltc::button></x-slot:actions>
    </x-fltc::infocard>
    climbed to the top of
    <x-fltc::infocard color="base" title="The Glass Tower" icon="castle-turret">
        <x-slot:trigger>the tower</x-slot:trigger>
        A lighthouse turned library on the northern cliffs.
    </x-fltc::infocard>
    and looked out over the moors.</p>'],
            ],
            'Timeline' => [
                ['entries with links and icons', '<x-fltc::timeline color="base" class="max-w-md">
    <x-fltc::timeline.item time="Today, 09:12" title="Chapter 12 published" href="#" icon="paper-plane-tilt">Sent to 214 readers.</x-fltc::timeline.item>
    <x-fltc::timeline.item time="Yesterday" title="Beta feedback">Three comments on chapter 11.</x-fltc::timeline.item>
    <x-fltc::timeline.item time="12 Oct" title="Draft started" icon="flag" />
</x-fltc::timeline>'],
            ],
        ],

        'Files' => [
            'File card' => [
                ['images open in the lightbox (click a preview, use the arrow keys)', '<x-fltc::lightbox color="base" />
<div class="grid w-full max-w-xl gap-2">
    <x-fltc::file-card color="base" name="scan-page-1.jpg" href="https://picsum.photos/seed/scan1/1200/900" src="https://picsum.photos/seed/scan1/120/120" lightbox="gallery-scans" />
    <x-fltc::file-card color="base" name="scan-page-2.jpg" href="https://picsum.photos/seed/scan2/1200/900" src="https://picsum.photos/seed/scan2/120/120" lightbox="gallery-scans" />
</div>'],
                ['previews by type', '<div class="grid w-full max-w-xl gap-2">
    <x-fltc::file-card color="base" name="cover-art.png" href="#" src="https://picsum.photos/seed/art/120/120" :size="2411724"><x-slot:actions><x-fltc::button color="primary" variant="outline" icon="trash" aria-label="Delete" /></x-slot:actions></x-fltc::file-card>
    <x-fltc::file-card color="base" name="chapter-01.md" href="#" :size="18304" excerpt="# Chapter One — The wind came off the moors before dawn, carrying salt and smoke. Mira climbed the last stair of the tower and looked north." meta="edited 2 h ago"><x-slot:actions><x-fltc::button color="primary" variant="outline" icon="pencil-simple" aria-label="Edit" /></x-slot:actions></x-fltc::file-card>
    <x-fltc::file-card color="base" name="manuscript-v3.docx" href="#" :size="812000" />
    <x-fltc::file-card color="base" name="contract.pdf" href="#" size="140 KB" />
    <x-fltc::file-card color="base" name="research.zip" :size="48000000" />
</div>'],
            ],
            'Upload' => [
                ['drop zone (drop files on it or click)', '<x-fltc::form.upload color="base" name="files[]" label="Attachments" note="Images or PDFs, up to 10 MB each." accept="image/*,.pdf" multiple wrapperClass="max-w-xl" />'],
                ['single file', '<x-fltc::form.upload color="base" name="manuscript" label="Manuscript" accept=".docx,.md" icon="file-doc" wrapperClass="max-w-xl" />'],
                ['with actions (pick a file to see them)', '<x-fltc::form.upload color="primary" name="contract" label="Contract" accept=".pdf" wrapperClass="max-w-xl">
    <x-slot:actions>
        <x-fltc::button color="base" variant="ghost" x-on:click="clear()">Cancel</x-fltc::button>
        <x-fltc::button color="primary" icon="upload-simple">Upload</x-fltc::button>
    </x-slot:actions>
</x-fltc::form.upload>'],
            ],
        ],

        'Overlays' => [
            'Modal' => [
                ['title, close button, footer', '<x-fltc::button color="primary" x-data x-on:click="$dispatch(\'open-modal\', \'gallery-titled\')">Open titled modal</x-fltc::button>
<x-fltc::modal name="gallery-titled" color="base" title="Edit ticket" description="Change state and assignee." cancelLabel="Cancel">
    <x-fltc::form.input.select id="g-state" label="State" color="primary"><option>Open</option><option>Closed</option></x-fltc::form.input.select>
    <x-slot:footer><x-fltc::button color="primary">Save</x-fltc::button></x-slot:footer>
</x-fltc::modal>'],
                ['default', '<x-fltc::button color="primary" x-data x-on:click="$dispatch(\'open-modal\', \'gallery-modal\')">Open modal</x-fltc::button>
<x-fltc::modal name="gallery-modal" color="base">
    <div class="space-y-4">
        <x-fltc::heading level="2" size="lg" color="base">Edit profile</x-fltc::heading>
        <x-fltc::subheading color="base">Changes are saved when you press Save.</x-fltc::subheading>
        <x-fltc::form.input.text color="base" label="Display name" value="Jane Doe" />
        <div class="flex justify-end gap-2">
            <x-fltc::button color="primary" variant="outline" x-on:click="close()">Close</x-fltc::button>
            <x-fltc::button color="primary" x-on:click="close()">Save</x-fltc::button>
        </div>
    </div>
</x-fltc::modal>'],
                ['confirm', '<x-fltc::button color="primary" variant="outline" icon="trash" x-data x-on:click="$dispatch(\'open-modal\', \'gallery-confirm\')">Delete…</x-fltc::button>
<x-fltc::modal.confirm name="gallery-confirm" color="base" title="Delete this post?" description="This cannot be undone.">
    <x-fltc::button color="red" x-on:click="close()">Delete</x-fltc::button>
</x-fltc::modal.confirm>'],
            ],
            'Dropdown' => [
                ['actions menu', '<x-fltc::dropdown color="base">
    <x-slot:trigger><x-fltc::button color="primary" icon="dots-three" iconPosition="after">Actions</x-fltc::button></x-slot:trigger>
    <x-fltc::dropdown.item href="#" icon="pencil-simple">Edit</x-fltc::dropdown.item>
    <x-fltc::dropdown.item icon="copy" x-on:click="console.log(\'duplicate\')">Duplicate</x-fltc::dropdown.item>
    <x-fltc::dropdown.item icon="archive" disabled>Archive (disabled)</x-fltc::dropdown.item>
    <x-fltc::separator class="my-1" />
    <x-fltc::dropdown.item href="#" method="delete" icon="trash" color="red">Delete</x-fltc::dropdown.item>
</x-fltc::dropdown>'],
                ['right-aligned, opens upward', '<div class="flex justify-end pt-48"><x-fltc::dropdown color="base" align="right" position="top" width="sm">
    <x-slot:trigger><x-fltc::button color="primary" variant="outline" icon="gear" /></x-slot:trigger>
    <x-fltc::dropdown.item href="#">Settings</x-fltc::dropdown.item>
    <x-fltc::dropdown.item href="#">Sign out</x-fltc::dropdown.item>
</x-fltc::dropdown></div>'],
                ['row actions in a table (the table wrapper scrolls and the neon skin clips it; the menu must not be clipped in any skin, last row flips upward)', '<x-fltc::table color="base">
    <x-fltc::table.head><x-fltc::table.row><x-fltc::table.cell as="th">Document</x-fltc::table.cell><x-fltc::table.cell as="th" class="text-right">Actions</x-fltc::table.cell></x-fltc::table.row></x-fltc::table.head>
    @foreach ([\'Purchase agreement\', \'Land charge\', \'Power of attorney\'] as $doc)
        <x-fltc::table.row>
            <x-fltc::table.cell>{{ $doc }}</x-fltc::table.cell>
            <x-fltc::table.cell class="text-right">
                <x-fltc::dropdown color="base" align="right">
                    <x-slot:trigger><x-fltc::button color="primary" height="xs" icon="dots-three" iconPosition="after">Actions</x-fltc::button></x-slot:trigger>
                    <x-fltc::dropdown.item icon="microsoft-word-logo">Edit in Word</x-fltc::dropdown.item>
                    <x-fltc::dropdown.item icon="download">Download</x-fltc::dropdown.item>
                    <x-fltc::dropdown.item icon="upload">Upload</x-fltc::dropdown.item>
                    <x-fltc::dropdown.item icon="gear">Properties</x-fltc::dropdown.item>
                    <x-fltc::separator class="my-1" />
                    <x-fltc::dropdown.item icon="trash" color="danger">Delete</x-fltc::dropdown.item>
                </x-fltc::dropdown>
            </x-fltc::table.cell>
        </x-fltc::table.row>
    @endforeach
</x-fltc::table>'],
            ],
            'Drawer' => [
                ['right-edge tabs (the Menu tab on the left edge is the gallery\'s own contents drawer)', '<x-fltc::drawer name="gallery-wiki" side="right" title="Wiki" label="Wiki" icon="book-open" color="base" offset="5rem" pinnable>
    Pinnable right drawer. Pin it, then click outside — it stays open.
</x-fltc::drawer>
<x-fltc::drawer name="gallery-notes" side="right" title="Notes" label="Notes" icon="note" color="base" offset="5rem" :order="1">
    Opening this closes the Wiki drawer first.
</x-fltc::drawer>
'],
                ['without a tab, opened by event', '<x-fltc::drawer name="gallery-quiet" side="left" title="Filters" color="base" offset="5rem">
    No activation tab — opened from a trigger.
</x-fltc::drawer>
<x-fltc::button color="primary" icon="funnel" x-data x-on:click="$dispatch(\'fltc-drawer-toggle\', \'gallery-quiet\')" data-fltc-drawer-trigger>Filters</x-fltc::button>'],
            ],
        ],

        'Code & Content' => [
            'Code' => [
                ['inline and block (copy, wrap, line numbers)', '<div class="w-full max-w-2xl space-y-3"><p class="text-sm">Your token: <x-fltc::code inline color="base">mcp_7f3a…c91e</x-fltc::code></p><x-fltc::code language="json" lines maxHeight="12rem" color="base" :value="$json" /></div>', ['json' => "{\n  \"ticket\": 1042,\n  \"state\": \"open\",\n  \"trace\": [\"App\\\\Http\\\\Kernel::handle\", \"Illuminate\\\\Pipeline\\\\Pipeline->then\"]\n}"]],
            ],
            'Prose' => [
                ['rendered Markdown', '<x-fltc::prose color="primary" class="max-w-2xl"><h2>Release notes</h2><p>The export now handles <strong>more than 50 rows</strong>. See <a href="#">the changelog</a> or ask <span class="mention">@ada</span>.</p><ul><li>Faster search</li><li>New <code>--dry-run</code> flag</li></ul><blockquote>It just works now.</blockquote><hr><pre>php artisan export --all</pre></x-fltc::prose>'],
            ],
            'Time' => [
                ['relative with the exact time on hover', '<span class="text-sm">Updated <x-fltc::time :value="now()->subMinutes(3)" color="base" />, created <x-fltc::time :value="now()->subDays(12)" :relative="false" format="LL" color="base" /></span>'],
            ],
            'Frame' => [
                ['embedded document (srcdoc)', '<x-fltc::frame color="base" title="Preview" height="10rem" srcdoc="<body style=&quot;font-family:sans-serif;padding:1rem&quot;><h3>Invoice 2026-114</h3><p>Total: 1,190.00 €</p></body>" class="max-w-xl" />'],
            ],
            'QR frame' => [
                ['code and loading', '<div class="flex items-end gap-4"><x-fltc::qr size="sm" color="base" label="Two-factor code"><svg viewBox="0 0 21 21" shape-rendering="crispEdges"><path fill="currentColor" d="M0 0h7v7H0zM14 0h7v7h-7zM0 14h7v7H0zM2 2v3h3V2zM16 2v3h3V2zM2 16v3h3v-3zM9 1h2v2H9zM9 5h3v2H9zM8 9h5v2H8zM14 9h2v3h-2zM9 13h2v4H9zM13 14h3v2h-3zM17 13h3v2h-3zM14 18h4v2h-4zM18 16h2v2h-2z"/></svg></x-fltc::qr><x-fltc::qr size="sm" color="base" /></div>'],
            ],
            'Toolbar' => [
                ['formatting bar', '<x-fltc::toolbar color="base" label="Format" class="w-fit"><x-fltc::toolbar.button icon="text-b" label="Bold" :active="true" /><x-fltc::toolbar.button icon="text-italic" label="Italic" /><x-fltc::toolbar.button icon="code" label="Code" /><x-fltc::toolbar.separator /><x-fltc::toolbar.button icon="list-bullets" label="List" /><x-fltc::toolbar.button icon="quotes" label="Quote" /></x-fltc::toolbar>'],
            ],
            'Toast on event' => [
                ['a window event shows a toast', '<x-fltc::toast.on event="gallery-saved" title="Saved." color="success" icon="ph ph-check" /><x-fltc::button color="primary" x-data x-on:click="window.dispatchEvent(new CustomEvent(\'gallery-saved\'))">Fire gallery-saved</x-fltc::button> <x-fltc::button color="base" variant="outline" x-data x-on:click="fltc.toast.warning(\'Heads up\', \'Called through fltc.toast.warning()\')">fltc.toast.warning()</x-fltc::button>'],
            ],
        ],

        'Utility' => [
            'Theme picker' => [
                ['skin + theme + mode (also in the Style drawer)', '<x-fltc::theme.picker :themes="[\'default\', \'dracula\', \'nord\', \'custom\']" skinStorageKey="fltc-gallery-skin" themeStorageKey="fltc-gallery-theme" />'],
            ],
            'Spinner' => [
                ['with text', '<x-fltc::spinner color="primary" size="sm" text="Loading tickets…" />'],
                ['sizes', '<span class="inline-flex items-center gap-4"><x-fltc::spinner color="primary" size="xs" /><x-fltc::spinner color="primary" size="sm" /><x-fltc::spinner color="primary" /><x-fltc::spinner color="primary" size="lg" /><x-fltc::spinner color="primary" size="xl" /></span>'],
                ['in a button (color="current")', '<x-fltc::button color="primary" x-data="{ busy: false }" x-on:click="busy = true; setTimeout(() => busy = false, 1500)"><x-fltc::spinner color="current" size="sm" class="mr-2" x-show="busy" x-cloak />Save</x-fltc::button>'],
            ],
            'Icon' => [
                ['variants', '<span class="text-2xl"><x-fltc::icon name="heart" variant="thin" after="2" /><x-fltc::icon name="heart" variant="regular" after="2" /><x-fltc::icon name="heart" variant="bold" after="2" /><x-fltc::icon name="heart" variant="fill" after="2" /><x-fltc::icon name="heart" variant="duotone" /></span>'],
                ['colors', '<span class="text-2xl"><x-fltc::icon name="circle" color="red" after="2" /><x-fltc::icon name="circle" color="amber" after="2" /><x-fltc::icon name="circle" color="emerald" after="2" /><x-fltc::icon name="circle" color="sky" after="2" /><x-fltc::icon name="circle" color="violet" /></span>'],
                ['sizes', '<span class="inline-flex items-baseline"><x-fltc::icon name="star" size="sm" after="2" /><x-fltc::icon name="star" size="lg" after="2" /><x-fltc::icon name="star" size="2xl" after="2" /><x-fltc::icon name="star" size="4xl" /></span>'],
            ],
            'Dark mode toggle' => [
                ['default (segmented)', '<x-fltc::darkmode.toggle color="base" />'],
                ['toggle', '<x-fltc::darkmode.toggle variant="toggle" color="base" colorOff="base" />'],
            ],
            'Page container' => [
                ['the gallery itself', '<div class="text-sm">This page\'s content column is an <code>x-fltc::container.page</code>: the drawer tabs on both edges sit in its gutters. Narrow the window and pin a drawer to see the gutters adapt.</div>'],
            ],
            'Container box' => [
                ['outline (frame only)', '<x-fltc::container.box color="base" variant="outline" class="max-w-sm">A bordered region without a card header.</x-fltc::container.box>'],
                ['default', '<x-fltc::container.box color="base" class="p-4 max-w-sm">Boxed content.</x-fltc::container.box>'],
                ['colour themes', '<div class="flex flex-wrap gap-4"><x-fltc::container.box color="green" class="p-4">Green box.</x-fltc::container.box><x-fltc::container.box color="red" class="p-4">Red box.</x-fltc::container.box></div>'],
            ],
        ],
    ];
}

function navbarExample(): string
{
    return <<<'BLADE'
        <x-fltc::nav.navbar color="base" class="rounded-xl border shadow-sm">
            <x-slot:left>
                <x-fltc::nav.navbar.link href="#" active><i class="ph ph-gauge"></i> Dashboard</x-fltc::nav.navbar.link>
                <x-fltc::nav.navbar.link href="#">Projects</x-fltc::nav.navbar.link>
                <x-fltc::nav.navbar.dropdown>
                    <x-slot:trigger>Resources</x-slot:trigger>
                    <x-fltc::nav.navbar.dropdown.link href="#">Docs</x-fltc::nav.navbar.dropdown.link>
                    <x-fltc::nav.navbar.dropdown.link href="#">Guides</x-fltc::nav.navbar.dropdown.link>
                </x-fltc::nav.navbar.dropdown>
            </x-slot:left>
            <x-slot:right>
                <x-fltc::nav.navbar.dropdown>
                    <x-slot:trigger>Account</x-slot:trigger>
                    <x-fltc::nav.navbar.dropdown.link href="#">Profile</x-fltc::nav.navbar.dropdown.link>
                    <x-fltc::nav.navbar.dropdown.postlink action="#">Sign out</x-fltc::nav.navbar.dropdown.postlink>
                </x-fltc::nav.navbar.dropdown>
            </x-slot:right>
        </x-fltc::nav.navbar>
        BLADE;
}

function navbarFooterExample(): string
{
    // stickyBottom pins the bar to the bottom with a top edge border. The
    // wrapper uses translate-x-0 to create a containing block so the otherwise
    // viewport-`fixed` bar sits at the bottom of this preview box instead.
    return <<<'BLADE'
        <div class="relative h-40 translate-x-0 overflow-hidden rounded-xl border border-base-200 dark:border-base-700">
            <div class="p-4 text-sm text-base-500 dark:text-base-400">Page content…</div>
            <x-fltc::nav.navbar color="base" stickyBottom>
                <x-slot:left>
                    <x-fltc::nav.navbar.link href="#">Home</x-fltc::nav.navbar.link>
                    <x-fltc::nav.navbar.link href="#">Pricing</x-fltc::nav.navbar.link>
                </x-slot:left>
                <x-slot:right>
                    <x-fltc::nav.navbar.item>© Acme</x-fltc::nav.navbar.item>
                </x-slot:right>
            </x-fltc::nav.navbar>
        </div>
        BLADE;
}

function sidebarExample(): string
{
    return <<<'BLADE'
        <x-fltc::nav.sidebar color="base" heightClass="h-96" class="rounded-xl border shadow-sm">
            <x-slot:brand>
                <span class="text-base font-semibold">Acme Inc.</span>
            </x-slot:brand>

            <x-fltc::nav.sidebar.link href="#" icon="ph ph-gauge" active>Dashboard</x-fltc::nav.sidebar.link>

            <x-fltc::nav.sidebar.group label="Settings" icon="ph ph-gear" open>
                <x-fltc::nav.sidebar.link href="#">Profile</x-fltc::nav.sidebar.link>
                <x-fltc::nav.sidebar.link href="#">Billing</x-fltc::nav.sidebar.link>
            </x-fltc::nav.sidebar.group>

            <x-fltc::nav.sidebar.link href="#" icon="ph ph-users">Team</x-fltc::nav.sidebar.link>

            <x-slot:footer>
                <x-fltc::nav.sidebar.footer>
                    <x-fltc::nav.sidebar.profile name="Ada Lovelace" email="ada@example.com">
                        <x-fltc::nav.sidebar.link href="#">Account</x-fltc::nav.sidebar.link>
                        <x-fltc::nav.sidebar.link href="#">Sign out</x-fltc::nav.sidebar.link>
                    </x-fltc::nav.sidebar.profile>
                </x-fltc::nav.sidebar.footer>
            </x-slot:footer>
        </x-fltc::nav.sidebar>
        BLADE;
}

function pinnableSidebarExample(): string
{
    return <<<'BLADE'
        <div class="flex h-80 overflow-hidden rounded-xl border shadow-sm">
            <x-fltc::nav.sidebar color="base" heightClass="h-full" headerHeight="sm" pinnable persist="fltc-gallery-sidebar" name="gallery-pin">
                <x-slot:brand><span class="font-semibold">Acme Inc.</span></x-slot:brand>
                <x-fltc::nav.sidebar.link href="#" icon="ph ph-house" active>Home</x-fltc::nav.sidebar.link>
                <x-fltc::nav.sidebar.link href="#" icon="ph ph-lifebuoy">Support</x-fltc::nav.sidebar.link>
                <x-slot:footer>
                    <x-fltc::nav.sidebar.footer :links="['Documentation' => '#', 'Imprint' => '#']" />
                </x-slot:footer>
            </x-fltc::nav.sidebar>
            <div class="min-w-0 flex-1">
                <x-fltc::nav.navbar color="base" height="sm">
                    <x-slot:left>
                        <x-fltc::nav.navbar.toggle pinnable target="gallery-pin" />
                        <x-fltc::nav.navbar.item>Customers</x-fltc::nav.navbar.item>
                    </x-slot:left>
                    <x-slot:right>
                        <x-fltc::badge color="primary" drawer="gallery-notes" icon="note">Notes</x-fltc::badge>
                    </x-slot:right>
                </x-fltc::nav.navbar>
                <p class="p-4 text-sm">Page content. The badge in the bar opens the Notes drawer.</p>
            </div>
        </div>
        BLADE;
}

function tableExample(bool $floating): string
{
    $floatAttr = $floating ? ' floating' : '';

    return <<<BLADE
        <x-fltc::table color="base"{$floatAttr} class="max-w-2xl">
            <x-fltc::table.head>
                <x-fltc::table.row>
                    <x-fltc::table.cell as="th">Brand</x-fltc::table.cell>
                    <x-fltc::table.cell as="th">Category</x-fltc::table.cell>
                    <x-fltc::table.cell as="th" numeric>Price</x-fltc::table.cell>
                    <x-fltc::table.cell as="th">Status</x-fltc::table.cell>
                </x-fltc::table.row>
            </x-fltc::table.head>
            <x-fltc::table.row>
                <x-fltc::table.cell>Apple</x-fltc::table.cell>
                <x-fltc::table.cell>Technology</x-fltc::table.cell>
                <x-fltc::table.cell numeric>200.00\$</x-fltc::table.cell>
                <x-fltc::table.cell><x-fltc::badge color="primary">available</x-fltc::badge></x-fltc::table.cell>
            </x-fltc::table.row>
            <x-fltc::table.row>
                <x-fltc::table.cell>Realme</x-fltc::table.cell>
                <x-fltc::table.cell>Technology</x-fltc::table.cell>
                <x-fltc::table.cell numeric>200.00\$</x-fltc::table.cell>
                <x-fltc::table.cell><x-fltc::badge color="primary">no stock</x-fltc::badge></x-fltc::table.cell>
            </x-fltc::table.row>
        </x-fltc::table>
        BLADE;
}

function stackedTableExample(): string
{
    return <<<'BLADE'
        <x-fltc::table color="base" stack="md" class="max-w-2xl">
            <x-fltc::table.head>
                <x-fltc::table.row>
                    <x-fltc::table.cell as="th">Customer</x-fltc::table.cell>
                    <x-fltc::table.cell as="th">Plan</x-fltc::table.cell>
                    <x-fltc::table.cell as="th" numeric>Seats</x-fltc::table.cell>
                    <x-fltc::table.cell as="th"></x-fltc::table.cell>
                </x-fltc::table.row>
            </x-fltc::table.head>
            <x-fltc::table.row>
                <x-fltc::table.cell card="title" label="Customer">Acme GmbH</x-fltc::table.cell>
                <x-fltc::table.cell label="Plan"><x-fltc::badge color="primary">Business</x-fltc::badge></x-fltc::table.cell>
                <x-fltc::table.cell numeric label="Seats">42</x-fltc::table.cell>
                <x-fltc::table.cell card="actions"><x-fltc::button color="primary" height="xs" icon="pencil-simple">Edit</x-fltc::button></x-fltc::table.cell>
            </x-fltc::table.row>
            <x-fltc::table.row>
                <x-fltc::table.cell card="title" label="Customer">Globex Corporation with a long name</x-fltc::table.cell>
                <x-fltc::table.cell label="Plan"><x-fltc::badge color="secondary">Starter</x-fltc::badge></x-fltc::table.cell>
                <x-fltc::table.cell numeric label="Seats">3</x-fltc::table.cell>
                <x-fltc::table.cell card="actions"><x-fltc::button color="primary" height="xs" icon="pencil-simple">Edit</x-fltc::button></x-fltc::table.cell>
            </x-fltc::table.row>
        </x-fltc::table>
        BLADE;
}

function dataTableExample(bool $empty): string
{
    $blade = <<<'BLADE'
        @php($p = new \Illuminate\Pagination\LengthAwarePaginator(ITEMS, TOTAL, 5, PAGE, ['path' => '#']))
        <x-fltc::data-table :paginator="$p" :livewire="false" search="search" per-page="perPage" accent-color="primary" id="gallery-data-table-TOTAL" empty-title="No customers found">
            <x-slot:filters>
                <x-fltc::form.checkbox id="gallery-data-table-archived-TOTAL" label="Archived" color="primary" />
            </x-slot:filters>
            <x-slot:actions>
                <x-fltc::button color="primary" icon="plus">New customer</x-fltc::button>
            </x-slot:actions>
            <x-slot:head>
                <x-fltc::table.row>
                    <x-fltc::table.cell as="th">Customer</x-fltc::table.cell>
                    <x-fltc::table.cell as="th">City</x-fltc::table.cell>
                    <x-fltc::table.cell as="th">Status</x-fltc::table.cell>
                    <x-fltc::table.cell as="th"></x-fltc::table.cell>
                </x-fltc::table.row>
            </x-slot:head>
            @foreach ($p as $n)
                <x-fltc::table.row>
                    <x-fltc::table.cell card="title" label="Customer">Customer #{{ $n }}</x-fltc::table.cell>
                    <x-fltc::table.cell label="City">Berlin</x-fltc::table.cell>
                    <x-fltc::table.cell label="Status"><x-fltc::badge color="success">active</x-fltc::badge></x-fltc::table.cell>
                    <x-fltc::table.cell card="actions"><x-fltc::button color="base" variant="outline" height="xs" icon="eye">Open</x-fltc::button></x-fltc::table.cell>
                </x-fltc::table.row>
            @endforeach
        </x-fltc::data-table>
        BLADE;

    return strtr($blade, $empty
        ? ['ITEMS' => '[]', 'TOTAL' => '0', 'PAGE' => '1']
        : ['ITEMS' => 'range(11, 15)', 'TOTAL' => '57', 'PAGE' => '3']);
}

function cardRowsExample(bool $floating): string
{
    $floatAttr = $floating ? ' floating' : '';

    return <<<BLADE
        <x-fltc::card color="base" class="max-w-2xl">
            <x-fltc::card.header class="px-4 py-3 font-semibold border-b border-base-200 dark:border-base-700">Products</x-fltc::card.header>
            <x-fltc::card.rows color="base"{$floatAttr}>
                <x-slot:head>
                    <x-fltc::table.row>
                        <x-fltc::table.cell as="th">Brand</x-fltc::table.cell>
                        <x-fltc::table.cell as="th" numeric>Price</x-fltc::table.cell>
                    </x-fltc::table.row>
                </x-slot:head>
                <x-fltc::table.row>
                    <x-fltc::table.cell>Apple</x-fltc::table.cell>
                    <x-fltc::table.cell numeric>200.00\$</x-fltc::table.cell>
                </x-fltc::table.row>
                <x-fltc::table.row>
                    <x-fltc::table.cell>Realme</x-fltc::table.cell>
                    <x-fltc::table.cell numeric>150.00\$</x-fltc::table.cell>
                </x-fltc::table.row>
            </x-fltc::card.rows>
        </x-fltc::card>
        BLADE;
}

function renderGalleryHtml(array $groups): string
{
    $sections = '';
    $nav = [];

    foreach ($groups as $section => $components) {
        $cards = '';
        $sectionId = 'section-'.\Illuminate\Support\Str::slug($section);
        $nav[$section] = ['id' => $sectionId, 'items' => []];

        foreach ($components as $componentName => $variants) {
            $cardId = \Illuminate\Support\Str::slug($section.' '.$componentName);
            $nav[$section]['items'][$cardId] = $componentName;
            $multi = count($variants) > 1;
            $blocks = '';

            foreach ($variants as $variant) {
                $label = $variant[0];
                $code = $variant[1];
                $data = $variant[2] ?? [];

                try {
                    $preview = Blade::render($code, $data);
                } catch (\Throwable $e) {
                    $preview = '<div class="text-sm text-red-600 dark:text-red-400 font-mono">'
                        .'⚠ render error (likely needs host-app context): '
                        .htmlspecialchars($e->getMessage())
                        .'</div>';
                }

                $source = htmlspecialchars(trim($code));

                $variantLabel = $multi
                    ? '<div class="mb-3 text-xs font-medium uppercase tracking-wide text-base-400 dark:text-base-500">'.htmlspecialchars($label).'</div>'
                    : '';

                $blocks .= <<<HTML
                    <div class="border-t border-base-100 dark:border-base-700 first:border-t-0">
                        <div class="p-6">
                            {$variantLabel}
                            <div class="flex flex-wrap items-start gap-3 rounded-md p-4 bg-[repeating-conic-gradient(#0000_0_25%,#00000008_0_50%)] dark:bg-none">{$preview}</div>
                        </div>
                        <pre class="m-0 px-6 py-4 text-sm leading-relaxed overflow-x-auto bg-base-50 dark:bg-base-900 text-base-700 dark:text-base-300 border-t border-base-100 dark:border-base-700"><code>{$source}</code></pre>
                    </div>
                    HTML;
            }

            // The gallery's own chrome is built from library components too, so a selected
            // skin restyles the whole page, not just the demos.
            $cards .= Blade::render(<<<'BLADE'
                <x-fltc::card color="base" :id="$cardId" class="block scroll-mt-24 bg-white dark:bg-base-800">
                    <x-fltc::card.header class="text-sm font-semibold">{{ $componentName }}</x-fltc::card.header>
                    {!! $blocks !!}
                </x-fltc::card>
                BLADE, ['cardId' => $cardId, 'componentName' => $componentName, 'blocks' => $blocks]);
        }

        $sectionHeading = Blade::render('<x-fltc::heading level="2" size="lg" color="base">{{ $section }}</x-fltc::heading>', ['section' => $section]);

        $sections .= <<<HTML
            <section id="{$sectionId}" class="scroll-mt-24 space-y-5">
                {$sectionHeading}
                <div class="space-y-5">{$cards}</div>
            </section>
            HTML;
    }

    // Theme variables, loaded inline (the picker lists the shipped themes and skins).
    $themeCss = file_get_contents(dirname(__DIR__).'/resources/css/themes.css');

    // The style controls live in a drawer (first tab on the right edge) so the header
    // stays one line on small screens. They are library components too, so they follow
    // the skin and colour like everything else on the page.
    $controls = Blade::render(<<<'BLADE'
        <x-fltc::drawer name="gallery-style" side="right" title="Style" label="Style" icon="palette" color="base" offset="5rem" :order="-1" pinnable>
            <div class="space-y-6">
                <x-fltc::theme.picker skinStorageKey="fltc-gallery-skin" themeStorageKey="fltc-gallery-theme" stacked />
                <x-fltc::text class="block text-xs opacity-75">Skin is the look (fonts, corners, lines, glow). Theme is the colour scheme: it colours the roles (primary, base, danger, …) the demos use. Custom picks a Tailwind palette per role. Demos with a fixed colour (green, red) keep it in every theme.</x-fltc::text>
            </div>
        </x-fltc::drawer>
        BLADE);
    $themeScript = Blade::render('<x-fltc::theme.script skinStorageKey="fltc-gallery-skin" themeStorageKey="fltc-gallery-theme" />');

    // Contents: a link to every section and card, filterable. Links close the drawer
    // unless it is pinned (they run inside the drawer's Alpine scope).
    $contents = Blade::render(<<<'BLADE'
        <x-fltc::drawer name="gallery-nav" side="left" title="Contents" label="Menu" icon="list" color="base" offset="5rem" width="18rem" pinnable>
            <div x-data="{ q: '' }" class="space-y-4">
                <x-fltc::form.input.text color="base" id="gallery-nav-filter" type="search" placeholder="Filter components…" icon="magnifying-glass" x-model="q" inline autocomplete="off" />
                @foreach ($nav as $section => $entry)
                    @php($terms = mb_strtolower($section.' '.implode(' ', $entry['items'])))
                    <div x-show="q === '' || @js($terms).includes(q.toLowerCase())">
                        <a href="#{{ $entry['id'] }}" x-on:click="if (! pinned) hide()" class="mb-1 block px-3 text-xs font-semibold uppercase tracking-wide text-base-500 hover:text-base-800 dark:text-base-400 dark:hover:text-base-100">{{ $section }}</a>
                        @foreach ($entry['items'] as $id => $name)
                            <div x-show="q === '' || @js(mb_strtolower($section.' '.$name)).includes(q.toLowerCase())">
                                <x-fltc::nav.sidebar.link color="base" href="#{{ $id }}" :active="false" x-on:click="if (! pinned) hide()">{{ $name }}</x-fltc::nav.sidebar.link>
                            </div>
                        @endforeach
                    </div>
                @endforeach
            </div>
        </x-fltc::drawer>
        BLADE, ['nav' => $nav]);

    $pageHeading = Blade::render(<<<'BLADE'
        <x-fltc::heading level="1" size="xl" color="base" glitch>fltc component gallery</x-fltc::heading>
        <x-fltc::subheading color="base" class="text-xs">Rendered through real Blade — regenerate with <code>./test.sh tests/GalleryTest.php</code></x-fltc::subheading>
        BLADE);
    [$bodyOpen, $bodyClose] = explode('%%content%%', Blade::render('<x-fltc::body color="base">%%content%%</x-fltc::body>'));

    $main = Blade::render('<x-fltc::container.page width="5xl" class="space-y-12">{!! $sections !!}</x-fltc::container.page>', ['sections' => $sections]);

    return <<<HTML
        <!doctype html>
        <html lang="en" class="">
        <head>
            <meta charset="utf-8">
            <meta name="viewport" content="width=device-width, initial-scale=1">
            <title>fltc — component gallery</title>
            <script src="https://cdn.tailwindcss.com"></script>
            <script>
                tailwind.config = {
                    darkMode: 'class',
                    theme: { extend: { colors: {
                        primary: { 50: 'rgb(var(--fltc-primary-50) / <alpha-value>)', 100: 'rgb(var(--fltc-primary-100) / <alpha-value>)', 200: 'rgb(var(--fltc-primary-200) / <alpha-value>)', 300: 'rgb(var(--fltc-primary-300) / <alpha-value>)', 400: 'rgb(var(--fltc-primary-400) / <alpha-value>)', 500: 'rgb(var(--fltc-primary-500) / <alpha-value>)', 600: 'rgb(var(--fltc-primary-600) / <alpha-value>)', 700: 'rgb(var(--fltc-primary-700) / <alpha-value>)', 800: 'rgb(var(--fltc-primary-800) / <alpha-value>)', 900: 'rgb(var(--fltc-primary-900) / <alpha-value>)', 950: 'rgb(var(--fltc-primary-950) / <alpha-value>)' },
                        secondary: { 50: 'rgb(var(--fltc-secondary-50) / <alpha-value>)', 100: 'rgb(var(--fltc-secondary-100) / <alpha-value>)', 200: 'rgb(var(--fltc-secondary-200) / <alpha-value>)', 300: 'rgb(var(--fltc-secondary-300) / <alpha-value>)', 400: 'rgb(var(--fltc-secondary-400) / <alpha-value>)', 500: 'rgb(var(--fltc-secondary-500) / <alpha-value>)', 600: 'rgb(var(--fltc-secondary-600) / <alpha-value>)', 700: 'rgb(var(--fltc-secondary-700) / <alpha-value>)', 800: 'rgb(var(--fltc-secondary-800) / <alpha-value>)', 900: 'rgb(var(--fltc-secondary-900) / <alpha-value>)', 950: 'rgb(var(--fltc-secondary-950) / <alpha-value>)' },
                        accent: { 50: 'rgb(var(--fltc-accent-50) / <alpha-value>)', 100: 'rgb(var(--fltc-accent-100) / <alpha-value>)', 200: 'rgb(var(--fltc-accent-200) / <alpha-value>)', 300: 'rgb(var(--fltc-accent-300) / <alpha-value>)', 400: 'rgb(var(--fltc-accent-400) / <alpha-value>)', 500: 'rgb(var(--fltc-accent-500) / <alpha-value>)', 600: 'rgb(var(--fltc-accent-600) / <alpha-value>)', 700: 'rgb(var(--fltc-accent-700) / <alpha-value>)', 800: 'rgb(var(--fltc-accent-800) / <alpha-value>)', 900: 'rgb(var(--fltc-accent-900) / <alpha-value>)', 950: 'rgb(var(--fltc-accent-950) / <alpha-value>)' },
                        base: { 50: 'rgb(var(--fltc-base-50) / <alpha-value>)', 100: 'rgb(var(--fltc-base-100) / <alpha-value>)', 200: 'rgb(var(--fltc-base-200) / <alpha-value>)', 300: 'rgb(var(--fltc-base-300) / <alpha-value>)', 400: 'rgb(var(--fltc-base-400) / <alpha-value>)', 500: 'rgb(var(--fltc-base-500) / <alpha-value>)', 600: 'rgb(var(--fltc-base-600) / <alpha-value>)', 700: 'rgb(var(--fltc-base-700) / <alpha-value>)', 800: 'rgb(var(--fltc-base-800) / <alpha-value>)', 900: 'rgb(var(--fltc-base-900) / <alpha-value>)', 950: 'rgb(var(--fltc-base-950) / <alpha-value>)' },
                        info: { 50: 'rgb(var(--fltc-info-50) / <alpha-value>)', 100: 'rgb(var(--fltc-info-100) / <alpha-value>)', 200: 'rgb(var(--fltc-info-200) / <alpha-value>)', 300: 'rgb(var(--fltc-info-300) / <alpha-value>)', 400: 'rgb(var(--fltc-info-400) / <alpha-value>)', 500: 'rgb(var(--fltc-info-500) / <alpha-value>)', 600: 'rgb(var(--fltc-info-600) / <alpha-value>)', 700: 'rgb(var(--fltc-info-700) / <alpha-value>)', 800: 'rgb(var(--fltc-info-800) / <alpha-value>)', 900: 'rgb(var(--fltc-info-900) / <alpha-value>)', 950: 'rgb(var(--fltc-info-950) / <alpha-value>)' },
                        success: { 50: 'rgb(var(--fltc-success-50) / <alpha-value>)', 100: 'rgb(var(--fltc-success-100) / <alpha-value>)', 200: 'rgb(var(--fltc-success-200) / <alpha-value>)', 300: 'rgb(var(--fltc-success-300) / <alpha-value>)', 400: 'rgb(var(--fltc-success-400) / <alpha-value>)', 500: 'rgb(var(--fltc-success-500) / <alpha-value>)', 600: 'rgb(var(--fltc-success-600) / <alpha-value>)', 700: 'rgb(var(--fltc-success-700) / <alpha-value>)', 800: 'rgb(var(--fltc-success-800) / <alpha-value>)', 900: 'rgb(var(--fltc-success-900) / <alpha-value>)', 950: 'rgb(var(--fltc-success-950) / <alpha-value>)' },
                        warning: { 50: 'rgb(var(--fltc-warning-50) / <alpha-value>)', 100: 'rgb(var(--fltc-warning-100) / <alpha-value>)', 200: 'rgb(var(--fltc-warning-200) / <alpha-value>)', 300: 'rgb(var(--fltc-warning-300) / <alpha-value>)', 400: 'rgb(var(--fltc-warning-400) / <alpha-value>)', 500: 'rgb(var(--fltc-warning-500) / <alpha-value>)', 600: 'rgb(var(--fltc-warning-600) / <alpha-value>)', 700: 'rgb(var(--fltc-warning-700) / <alpha-value>)', 800: 'rgb(var(--fltc-warning-800) / <alpha-value>)', 900: 'rgb(var(--fltc-warning-900) / <alpha-value>)', 950: 'rgb(var(--fltc-warning-950) / <alpha-value>)' },
                        danger: { 50: 'rgb(var(--fltc-danger-50) / <alpha-value>)', 100: 'rgb(var(--fltc-danger-100) / <alpha-value>)', 200: 'rgb(var(--fltc-danger-200) / <alpha-value>)', 300: 'rgb(var(--fltc-danger-300) / <alpha-value>)', 400: 'rgb(var(--fltc-danger-400) / <alpha-value>)', 500: 'rgb(var(--fltc-danger-500) / <alpha-value>)', 600: 'rgb(var(--fltc-danger-600) / <alpha-value>)', 700: 'rgb(var(--fltc-danger-700) / <alpha-value>)', 800: 'rgb(var(--fltc-danger-800) / <alpha-value>)', 900: 'rgb(var(--fltc-danger-900) / <alpha-value>)', 950: 'rgb(var(--fltc-danger-950) / <alpha-value>)' },
                    } } },
                };
            </script>
            <!-- restores the chosen skin, theme and dark mode before first paint -->
            {$themeScript}
            <style>{$themeCss}</style>
            <!-- skins; relative to gallery.html so the fonts resolve from the repo -->
            <link rel="stylesheet" href="resources/css/skin-effects.css">
            <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3/dist/cdn.min.js"></script>
            <link rel="stylesheet" href="https://unpkg.com/@phosphor-icons/web@2.1.1/src/regular/style.css">
            <link href="https://fonts.googleapis.com/css?family=Material+Icons|Material+Icons+Outlined|Material+Icons+Round" rel="stylesheet">
        </head>
        {$bodyOpen}
            <header class="sticky top-0 z-50 flex items-center justify-between px-6 py-4 bg-white/80 dark:bg-base-800/80 backdrop-blur border-b border-base-200 dark:border-base-700">
                <div>
                    {$pageHeading}
                </div>
            </header>
            {$controls}
            {$contents}
            <main class="py-8">
                {$main}
            </main>
        {$bodyClose}
        </html>
        HTML;
}

it('generates the visual component gallery', function () {
    // Form components read Laravel's shared error bag (normally provided by the
    // session middleware); share an empty one so they render standalone.
    View::share('errors', new ViewErrorBag);

    $html = renderGalleryHtml(galleryGroups());

    $path = dirname(__DIR__).'/gallery.html';
    file_put_contents($path, $html);

    expect($path)->toBeFile()
        ->and($html)->toContain('component gallery')
        ->and($html)->toContain('x-fltc::table'); // sanity: snippets present
});
