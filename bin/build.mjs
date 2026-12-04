import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';
import { compile, optimize } from '@tailwindcss/node';

const __filename = fileURLToPath(import.meta.url);
const __dirname = path.dirname(__filename);
const packageRoot = path.resolve(__dirname, '..');
const cssDir = path.join(packageRoot, 'resources', 'css');
const distDir = path.join(packageRoot, 'resources', 'dist');
const outputPath = path.join(distDir, 'filament-compact-theme.css');

const candidateVendorThemes = [
    path.resolve(packageRoot, 'vendor/filament/filament/resources/css/theme.css'),
    path.resolve(packageRoot, '../../vendor/filament/filament/resources/css/theme.css'),
];

const vendorThemePath = candidateVendorThemes.find((candidate) => fs.existsSync(candidate));

if (!vendorThemePath) {
    console.error('Could not locate vendor/filament/filament/resources/css/theme.css.');
    console.error('Run "composer install" in the package directory or build from a host Laravel app.');
    process.exit(1);
}

const relativeVendorThemePath = path.relative(cssDir, vendorThemePath).split(path.sep).join('/');

const cssInput = [
    `@import '${relativeVendorThemePath}';`,
    `@import './compact.css';`,
    '',
].join('\n');

const compiler = await compile(cssInput, {
    base: cssDir,
    from: path.join(cssDir, 'theme.css'),
    onDependency: () => {},
});

const rawCss = compiler.build([]);
const { code } = optimize(rawCss, {
    file: 'filament-compact-theme.css',
    minify: true,
});

fs.mkdirSync(distDir, { recursive: true });
fs.writeFileSync(outputPath, code);

const sizeKb = (Buffer.byteLength(code, 'utf8') / 1024).toFixed(1);
console.log(`Built ${outputPath} (${sizeKb} KB)`);
