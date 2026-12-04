<?php

declare(strict_types=1);

$packageRoot = dirname(__DIR__);
$iconsDirectory = $packageRoot.'/vendor/mallardduck/blade-lucide-icons/resources/svg/icons';
$outputPath = $packageRoot.'/src/Icons/Lucide.php';

if (! is_dir($iconsDirectory)) {
    fwrite(STDERR, "Lucide icons directory not found: {$iconsDirectory}\n");
    fwrite(STDERR, "Run `composer install` in {$packageRoot} first.\n");
    exit(1);
}

$svgFiles = glob($iconsDirectory.'/*.svg');

if ($svgFiles === false || $svgFiles === []) {
    fwrite(STDERR, "No SVG files found in {$iconsDirectory}\n");
    exit(1);
}

$icons = array_map(
    static fn (string $file): string => basename($file, '.svg'),
    $svgFiles,
);

sort($icons, SORT_STRING);

$cases = [];
$seenCases = [];

foreach ($icons as $icon) {
    $caseName = str_replace(' ', '', ucwords(str_replace(['-', '_'], ' ', $icon)));

    if (! preg_match('/^[A-Za-z_][A-Za-z0-9_]*$/', $caseName)) {
        fwrite(STDERR, "Invalid PHP enum case name '{$caseName}' generated from '{$icon}'.\n");
        exit(1);
    }

    if (isset($seenCases[$caseName])) {
        fwrite(STDERR, "Duplicate enum case name '{$caseName}' for '{$seenCases[$caseName]}' and '{$icon}'.\n");
        exit(1);
    }

    $seenCases[$caseName] = $icon;
    $cases[] = "    case {$caseName} = '{$icon}';";
}

$casesBlock = implode("\n", $cases);

$content = <<<PHP
<?php

namespace Siddiqar\FilamentCompactTheme\Icons;

use Filament\Support\Contracts\ScalableIcon;
use Filament\Support\Enums\IconSize;

enum Lucide: string implements ScalableIcon
{
{$casesBlock}

    public function getIconForSize(IconSize \$size = IconSize::Medium): string
    {
        return "lucide-{\$this->value}";
    }
}

PHP;

$outputDirectory = dirname($outputPath);

if (! is_dir($outputDirectory)) {
    mkdir($outputDirectory, 0755, true);
}

if (file_put_contents($outputPath, $content) === false) {
    fwrite(STDERR, "Failed to write {$outputPath}\n");
    exit(1);
}

fwrite(STDOUT, 'Generated '.count($cases)." Lucide enum cases in {$outputPath}\n");
