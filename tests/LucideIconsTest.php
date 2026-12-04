<?php

use Filament\Actions\View\ActionsIconAlias;
use Filament\Forms\View\FormsIconAlias;
use Filament\Infolists\View\InfolistsIconAlias;
use Filament\Notifications\View\NotificationsIconAlias;
use Filament\Panel;
use Filament\QueryBuilder\View\QueryBuilderIconAlias;
use Filament\Schemas\View\SchemasIconAlias;
use Filament\Support\Contracts\ScalableIcon;
use Filament\Support\Enums\IconSize;
use Filament\Support\Facades\FilamentIcon;
use Filament\Support\View\SupportIconAlias;
use Filament\Tables\View\TablesIconAlias;
use Filament\View\PanelsIconAlias;
use Filament\Widgets\View\WidgetsIconAlias;
use Illuminate\Support\Facades\Blade;
use Siddiqar\FilamentCompactTheme\CompactThemePlugin;
use Siddiqar\FilamentCompactTheme\Icons\Lucide;
use Siddiqar\FilamentCompactTheme\Icons\LucideIcons;

use function Filament\Support\generate_icon_html;

it('implements ScalableIcon on the Lucide enum and renders via generate_icon_html', function (): void {
    expect(Lucide::House)->toBeInstanceOf(ScalableIcon::class);

    foreach (IconSize::cases() as $size) {
        expect(Lucide::House->getIconForSize($size))->toBe('lucide-house');
    }

    expect(Lucide::House->getIconForSize())->toBe('lucide-house');

    $html = generate_icon_html(Lucide::House)?->toHtml();

    expect($html)
        ->toContain('<svg')
        ->toContain('fi-icon')
        ->toContain('fi-size-md');
});

it('renders Lucide icons via Blade components and svg helper', function (): void {
    $bladeHtml = Blade::render('<x-lucide-house class="size-4" />');
    $svgHtml = svg('lucide-house')->toHtml();

    expect($bladeHtml)
        ->toContain('<svg')
        ->toContain('size-4');

    expect($svgHtml)->toContain('<svg');
});

it('maps every Filament v5 icon alias to a valid, renderable Lucide icon', function (): void {
    $aliasClasses = [
        ActionsIconAlias::class,
        FormsIconAlias::class,
        InfolistsIconAlias::class,
        NotificationsIconAlias::class,
        PanelsIconAlias::class,
        QueryBuilderIconAlias::class,
        SchemasIconAlias::class,
        SupportIconAlias::class,
        TablesIconAlias::class,
        WidgetsIconAlias::class,
    ];

    $mappings = LucideIcons::all();

    foreach ($aliasClasses as $aliasClass) {
        $constants = (new ReflectionClass($aliasClass))->getConstants();

        foreach ($constants as $constantName => $aliasValue) {
            expect(array_key_exists($aliasValue, $mappings))
                ->toBeTrue("Missing Lucide mapping for {$aliasClass}::{$constantName} ({$aliasValue}).");
        }
    }

    foreach (array_unique($mappings, SORT_REGULAR) as $icon) {
        expect($icon)->toBeInstanceOf(Lucide::class);

        $html = generate_icon_html($icon)?->toHtml();

        expect(str_contains((string) $html, '<svg'))
            ->toBeTrue("Failed to render SVG for Lucide::{$icon->name} ({$icon->value}).");
    }
});

it('registers Lucide icon aliases when booting a panel', function (): void {
    $panel = Panel::make()->id('lucide-boot');
    $panel->boot();

    expect(FilamentIcon::resolve(PanelsIconAlias::PAGES_DASHBOARD_NAVIGATION_ITEM))
        ->toBe(Lucide::House);
    expect(FilamentIcon::resolve(ActionsIconAlias::DELETE_ACTION))
        ->toBe(Lucide::Trash2);
    expect(FilamentIcon::resolve(TablesIconAlias::REORDER_HANDLE))
        ->toBe(Lucide::GripVertical);
});

it('preserves user overrides from panel icons and FilamentIcon::register', function (): void {
    FilamentIcon::register([
        ActionsIconAlias::EDIT_ACTION => 'heroicon-o-pencil',
    ]);

    $panel = Panel::make()
        ->id('lucide-overrides')
        ->icons([
            PanelsIconAlias::PAGES_DASHBOARD_NAVIGATION_ITEM => 'heroicon-o-home',
        ]);

    $panel->boot();

    expect(FilamentIcon::resolve(PanelsIconAlias::PAGES_DASHBOARD_NAVIGATION_ITEM))
        ->toBe('heroicon-o-home');
    expect(FilamentIcon::resolve(ActionsIconAlias::EDIT_ACTION))
        ->toBe('heroicon-o-pencil');
    expect(FilamentIcon::resolve(ActionsIconAlias::DELETE_ACTION))
        ->toBe(Lucide::Trash2);
});

it('respects withoutIcons() per panel while keeping Lucide enum and Blade components functional', function (): void {
    $panel = Panel::make()
        ->id('no-icons')
        ->plugin(
            CompactThemePlugin::make()->withoutIcons(),
        );

    $panel->boot();

    expect(FilamentIcon::resolve(PanelsIconAlias::PAGES_DASHBOARD_NAVIGATION_ITEM))->toBeNull();
    expect(generate_icon_html(Lucide::House)?->toHtml())->toContain('<svg');
    expect(Blade::render('<x-lucide-house class="size-4" />'))->toContain('<svg');
});

it('respects config filament-compact-theme.icons = false and closure options', function (): void {
    config()->set('filament-compact-theme.icons', false);

    $configPanel = Panel::make()->id('config-no-icons');
    $configPanel->boot();

    expect(FilamentIcon::resolve(PanelsIconAlias::PAGES_DASHBOARD_NAVIGATION_ITEM))->toBeNull();

    $closurePanel = Panel::make()
        ->id('closure-no-icons')
        ->plugin(
            CompactThemePlugin::make()->icons(fn (): bool => false),
        );
    $closurePanel->boot();

    expect(FilamentIcon::resolve(ActionsIconAlias::DELETE_ACTION))->toBeNull();
});
