<?php

namespace Siddiqar\FilamentCompactTheme;

use Filament\Panel;
use Filament\Support\Assets\Asset;
use Filament\Support\Assets\Theme;
use Filament\Support\Facades\FilamentAsset;
use Spatie\LaravelPackageTools\Commands\InstallCommand;
use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;

class CompactThemeServiceProvider extends PackageServiceProvider
{
    public static string $name = 'filament-compact-theme';

    public function configurePackage(Package $package): void
    {
        $package
            ->name(static::$name)
            ->hasConfigFile()
            ->hasInstallCommand(function (InstallCommand $command): void {
                $command
                    ->publishConfigFile()
                    ->askToStarRepoOnGitHub('siddiqar/filament-compact-theme');
            });
    }

    public function packageRegistered(): void
    {
        if ((bool) config('filament-compact-theme.auto_apply', true)) {
            Panel::configureUsing(function (Panel $panel): void {
                $panel->plugin(CompactThemePlugin::make());
            });
        }
    }

    public function packageBooted(): void
    {
        FilamentAsset::register(
            $this->getAssets(),
            $this->getAssetPackageName(),
        );
    }

    protected function getAssetPackageName(): ?string
    {
        return 'siddiqar/filament-compact-theme';
    }

    /**
     * @return array<Asset>
     */
    protected function getAssets(): array
    {
        return [
            Theme::make(
                CompactThemePlugin::THEME_ID,
                __DIR__.'/../resources/dist/filament-compact-theme.css',
            ),
        ];
    }
}
