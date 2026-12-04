<?php

namespace Siddiqar\FilamentCompactTheme;

use Closure;
use Filament\Contracts\Plugin;
use Filament\Panel;
use Filament\Support\Concerns\EvaluatesClosures;
use Filament\Support\Icons\IconManager;
use Siddiqar\FilamentCompactTheme\Icons\LucideIcons;

class CompactThemePlugin implements Plugin
{
    use EvaluatesClosures;

    public const ID = 'filament-compact-theme';

    public const THEME_ID = 'filament-compact-theme';

    protected bool|Closure|null $hasTheme = null;

    protected bool|Closure|null $hasIcons = null;

    protected string|Closure|null $sidebarWidth = null;

    protected string|Closure|null $collapsedSidebarWidth = null;

    protected bool $hasCustomSidebarWidth = false;

    protected bool $hasCustomCollapsedSidebarWidth = false;

    public static function make(): static
    {
        return app(static::class);
    }

    public static function get(): static
    {
        return filament(app(static::class)->getId());
    }

    public function getId(): string
    {
        return static::ID;
    }

    public function theme(bool|Closure $condition = true): static
    {
        $this->hasTheme = $condition;

        return $this;
    }

    public function withoutTheme(): static
    {
        return $this->theme(false);
    }

    public function hasTheme(): bool
    {
        if ($this->hasTheme !== null) {
            return (bool) $this->evaluate($this->hasTheme);
        }

        return (bool) config('filament-compact-theme.theme', true);
    }

    public function icons(bool|Closure $condition = true): static
    {
        $this->hasIcons = $condition;

        return $this;
    }

    public function withoutIcons(): static
    {
        return $this->icons(false);
    }

    public function hasIcons(): bool
    {
        if ($this->hasIcons !== null) {
            return (bool) $this->evaluate($this->hasIcons);
        }

        return (bool) config('filament-compact-theme.icons', true);
    }

    public function sidebarWidth(string|Closure|null $width): static
    {
        $this->sidebarWidth = $width;
        $this->hasCustomSidebarWidth = true;

        return $this;
    }

    public function getSidebarWidth(): ?string
    {
        if ($this->hasCustomSidebarWidth) {
            return $this->evaluate($this->sidebarWidth);
        }

        return config('filament-compact-theme.sidebar_width', '15rem');
    }

    public function collapsedSidebarWidth(string|Closure|null $width): static
    {
        $this->collapsedSidebarWidth = $width;
        $this->hasCustomCollapsedSidebarWidth = true;

        return $this;
    }

    public function getCollapsedSidebarWidth(): ?string
    {
        if ($this->hasCustomCollapsedSidebarWidth) {
            return $this->evaluate($this->collapsedSidebarWidth);
        }

        return config('filament-compact-theme.collapsed_sidebar_width', '3.5rem');
    }

    public function register(Panel $panel): void
    {
        if ($this->hasTheme()) {
            $panel->theme(static::THEME_ID);
        } elseif (blank($panel->getViteTheme())) {
            $panel->theme($panel->getDefaultTheme());
        }

        if (filled($sidebarWidth = $this->getSidebarWidth())) {
            $panel->sidebarWidth($sidebarWidth);
        }

        if (filled($collapsedSidebarWidth = $this->getCollapsedSidebarWidth())) {
            $panel->collapsedSidebarWidth($collapsedSidebarWidth);
        }
    }

    public function boot(Panel $panel): void
    {
        if (! $this->hasIcons()) {
            return;
        }

        $iconManager = app(IconManager::class);
        $icons = [];

        foreach (LucideIcons::all() as $alias => $icon) {
            if ($iconManager->resolve($alias) === null) {
                $icons[$alias] = $icon;
            }
        }

        $iconManager->register($icons);
    }
}
