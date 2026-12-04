<?php
declare(strict_types=1);

/**
 * 12/DEC Project 2 v2 — 100% Offline Asset & Zero-Security / Zero-CDN Verifier.
 */

$rootDir = dirname(__DIR__);
$errors = [];

$requiredFiles = [
    $rootDir . '/public/assets/vendor/gsap/gsap.min.js'         => 50000,
    $rootDir . '/public/assets/vendor/gsap/ScrollTrigger.min.js'=> 30000,
    $rootDir . '/public/assets/css/fonts.css'                   => 2000,
    $rootDir . '/public/assets/icons/sprite.svg'                => 2000,
    $rootDir . '/public/assets/demo/emblem-12dec.svg'           => 500,
];

foreach ($requiredFiles as $path => $minSize) {
    if (!is_file($path) || filesize($path) < $minSize) {
        $errors[] = 'Missing or incomplete local asset: ' . $path;
    }
}

$woffCount = count(glob($rootDir . '/public/assets/fonts/*.woff2') ?: []);
if ($woffCount < 30) {
    $errors[] = "Expected >= 30 local WOFF2 fonts, found {$woffCount}";
}

$demoCount = count(glob($rootDir . '/public/assets/demo/*.svg') ?: []);
if ($demoCount < 60) {
    $errors[] = "Expected >= 60 local demo SVGs, found {$demoCount}";
}

// Verify zero external CDN references across views, CSS, and authored JS
foreach ([$rootDir . '/views', $rootDir . '/public/assets/css', $rootDir . '/public/assets/js'] as $scanDir) {
    if (!is_dir($scanDir)) {
        continue;
    }
    $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($scanDir));
    foreach ($it as $f) {
        if (!$f->isFile()) {
            continue;
        }
        $ext = strtolower($f->getExtension());
        if (!in_array($ext, ['php', 'css', 'js'], true)) {
            continue;
        }
        $raw = (string) file_get_contents($f->getPathname());
        if (preg_match('/<(script|link)[^>]+(src|href)=["\']https?:\/\//i', $raw)) {
            $errors[] = 'External CDN tag detected in ' . $f->getPathname();
        }
        if ($ext === 'css' && preg_match('/url\(["\']?https?:\/\//i', $raw)) {
            $errors[] = 'External CSS url() detected in ' . $f->getPathname();
        }
        if ($ext === 'css' && preg_match('/position\s*:\s*sticky/i', $raw)) {
            $errors[] = 'Sticky positioning detected in ' . $f->getPathname();
        }
    }
}

// Verify zero security classes or tables remain in v2
if (is_dir($rootDir . '/src/Security')) {
    $errors[] = 'Unexpected src/Security directory found in zero-security v2 build';
}

if (!empty($errors)) {
    fwrite(STDERR, "[OFFLINE AUDIT FAILED]\n - " . implode("\n - ", $errors) . "\n");
    exit(1);
}

echo "[OFFLINE AUDIT PASS] GSAP, ScrollTrigger, {$woffCount} WOFF2 fonts, {$demoCount} SVGs verified — ZERO external CDNs & ZERO security overhead.\n";
exit(0);
