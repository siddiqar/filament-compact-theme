<?php

use Filament\Panel;
use Filament\Support\Facades\FilamentAsset;
use Siddiqar\FilamentCompactTheme\CompactThemePlugin;

it('registers the pre-compiled compact theme asset', function (): void {
    $theme = FilamentAsset::getTheme(CompactThemePlugin::THEME_ID);

    expect($theme)->not->toBeNull();
    expect(file_exists($theme->getPath()))->toBeTrue();
});

it('auto-applies the compact theme and sidebar defaults to panels', function (): void {
    $panel = Panel::make()->id('admin');

    expect($panel->hasPlugin(CompactThemePlugin::ID))->toBeTrue();
    expect($panel->getTheme()->getId())->toBe(CompactThemePlugin::THEME_ID);
    expect($panel->getSidebarWidth())->toBe('15rem');
    expect($panel->getCollapsedSidebarWidth())->toBe('3.5rem');
});

it('allows overriding sidebar widths and disabling the compact theme per panel', function (): void {
    $panel = Panel::make()
        ->id('custom')
        ->plugin(
            CompactThemePlugin::make()
                ->sidebarWidth('18rem')
                ->collapsedSidebarWidth('4rem')
                ->withoutTheme(),
        );

    expect($panel->getSidebarWidth())->toBe('18rem');
    expect($panel->getCollapsedSidebarWidth())->toBe('4rem');
    expect($panel->getTheme()->getId())->toBe('app');
});

it('lets an explicit viteTheme take precedence over the compact theme', function (): void {
    $panel = Panel::make()
        ->id('vite')
        ->viteTheme('resources/css/filament/admin/theme.css');

    expect($panel->getViteTheme())->toBe('resources/css/filament/admin/theme.css');
});

it('evaluates closure options for theme and sidebar widths', function (): void {
    $panel = Panel::make()
        ->id('closure')
        ->plugin(
            CompactThemePlugin::make()
                ->theme(fn (): bool => false)
                ->sidebarWidth(fn (): string => '17rem')
                ->collapsedSidebarWidth(fn (): string => '4.25rem'),
        );

    expect($panel->getSidebarWidth())->toBe('17rem');
    expect($panel->getCollapsedSidebarWidth())->toBe('4.25rem');
    expect($panel->getTheme()->getId())->toBe('app');
});
