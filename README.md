# Filament Compact Theme

Pre-compiled compact theme, **Lucide Icons** (Blade components, PHP enum, and automatic Filament UI replacement), and panel defaults (`sidebarWidth: 15rem`, `collapsedSidebarWidth: 3.5rem`) for **Filament v5**.

Install once in a fresh Laravel + Filament v5 project — no Vite or npm setup required.

---

## Quick Start (1 Command)

```bash
laravel new my-app && cd my-app
composer require filament/filament:"^5.0" && php artisan filament:install --panels
composer require siddiqar/filament-compact-theme
```

Because `filament:install --panels` adds `@php artisan filament:upgrade` to `composer.json`, installing this package automatically publishes the compiled CSS asset and applies the compact theme + sidebar widths to every panel.

---

## Configuration

Publish the configuration file if you want to customize global defaults or disable auto-apply:

```bash
php artisan filament-compact-theme:install
# or
php artisan vendor:publish --tag="filament-compact-theme-config"
```

`config/filament-compact-theme.php`:

```php
return [
    'auto_apply' => true,
    'theme' => true,
    'icons' => true,
    'sidebar_width' => '15rem',
    'collapsed_sidebar_width' => '3.5rem',
];
```

### Per-Panel Overrides

Even with `auto_apply => true`, you can customize or disable options per panel in your `PanelProvider`:

```php
use Siddiqar\FilamentCompactTheme\CompactThemePlugin;

public function panel(Panel $panel): Panel
{
    return $panel
        ->id('admin')
        ->plugin(
            CompactThemePlugin::make()
                ->sidebarWidth('16rem')
                ->collapsedSidebarWidth('4rem')
        );
}
```

To disable the compact theme CSS on a specific panel while keeping the sidebar widths and Lucide icons:

```php
->plugin(
    CompactThemePlugin::make()->withoutTheme()
)
```

To disable automatic Lucide icon replacement on a specific panel (keeping Filament's default Heroicons):

```php
->plugin(
    CompactThemePlugin::make()->withoutIcons()
)
```

If `auto_apply` is set to `false` in `config/filament-compact-theme.php`, register the plugin manually per panel with `->plugin(CompactThemePlugin::make())`.

---

## Lucide Icons

This package includes [`mallardduck/blade-lucide-icons`](https://github.com/mallardduck/blade-lucide-icons) and automatically replaces all built-in Filament v5 UI icon aliases with Lucide icons when a panel boots.

### Overriding Individual Icons

Your own `$panel->icons([...])` and `FilamentIcon::register([...])` calls always take precedence over the plugin's defaults:

```php
use Filament\View\PanelsIconAlias;
use Siddiqar\FilamentCompactTheme\Icons\Lucide;

$panel->icons([
    PanelsIconAlias::PAGES_DASHBOARD_NAVIGATION_ITEM => Lucide::LayoutDashboard,
]);
```

### Using the `Lucide` Enum

`Siddiqar\FilamentCompactTheme\Icons\Lucide` implements Filament's `ScalableIcon` contract and works anywhere `Heroicon` is accepted (Resources, Actions, Forms, Tables, Infolists, and `HasIcon` enums):

```php
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Siddiqar\FilamentCompactTheme\Icons\Lucide;

class UserResource extends Resource
{
    protected static string | BackedEnum | null $navigationIcon = Lucide::Users;

    // ...
}

TextInput::make('email')
    ->prefixIcon(Lucide::Mail);

Action::make('export')
    ->icon(Lucide::Download);
```

### Using Lucide in Blade

All Lucide icons are also available as Blade components and via `svg()` / `<x-filament::icon>`:

```blade
<x-lucide-house class="size-5" />

@svg('lucide-search', 'size-4')

<x-filament::icon :icon="\Siddiqar\FilamentCompactTheme\Icons\Lucide::Settings" class="size-5" />
```

### Regenerating the `Lucide` Enum

When updating `mallardduck/blade-lucide-icons` to a newer icon release, regenerate `src/Icons/Lucide.php`:

```bash
composer generate-icons
# or
php bin/generate-icons.php
```

---

## Extending with a Custom Vite Theme

If a project needs its own custom Vite theme (e.g. for custom Blade views or Tailwind classes), run `php artisan make:filament-theme` and import `compact.css` in `resources/css/filament/admin/theme.css`:

```css
@import '../../../../vendor/filament/filament/resources/css/theme.css';
@import '../../../../vendor/siddiqar/filament-compact-theme/resources/css/compact.css';

@source '../../../../app/Filament/**/*';
@source '../../../../resources/views/filament/**/*';
```

Filament v5 automatically gives `->viteTheme(...)` precedence over the pre-compiled plugin theme.

---

## Publishing to GitHub & Packagist

1. Initialize Git inside this package folder and push to GitHub (`https://github.com/siddiqar/filament-compact-theme`):
   ```bash
   git init
   git add .
   git commit -m "Initial release"
   git tag v1.0.0
   git branch -M main
   git remote add origin git@github.com:siddiqar/filament-compact-theme.git
   git push -u origin main --tags
   ```
2. Submit the repository URL on [Packagist](https://packagist.org/packages/submit).

---

## Rebuilding the Pre-Compiled CSS

When updating `resources/css/compact.css` or targeting a newer Filament v5 patch release:

```bash
composer install
npm install
npm run build
```

Commit the updated `resources/dist/filament-compact-theme.css` before tagging a new release.
