<?php
declare(strict_types=1);

/**
 * 12/DEC Project 2 v2 — Static Offline Student & Faculty Photo Batch Synchronizer.
 *
 * Usage:
 *   docker compose exec -T app php bin/sync_static_photos.php --dry-run
 *   docker compose exec -T app php bin/sync_static_photos.php --apply --focal-y=28
 */

$rootDir = dirname(__DIR__);
require_once $rootDir . '/src/Core/Autoloader.php';
\App\Core\Autoloader::register($rootDir . '/src');

$args = array_slice($argv ?? [], 1);
$apply = in_array('--apply', $args, true) && !in_array('--dry-run', $args, true);
$focalX = 50;
$focalY = 30;

foreach ($args as $arg) {
    if (str_starts_with($arg, '--focal-x=')) {
        $focalX = \App\Core\Validator::clampInt(substr($arg, 10), 0, 100, 50);
    } elseif (str_starts_with($arg, '--focal-y=')) {
        $focalY = \App\Core\Validator::clampInt(substr($arg, 10), 0, 100, 30);
    }
}

$bootstrap = new \App\Core\Bootstrap($rootDir);
$services = $bootstrap->services();
/** @var \App\Services\MediaUploadService $mediaSvc */
$mediaSvc = $services['mediaSvc'];

$res = $mediaSvc->syncStaticFolders($apply, $focalX, $focalY);

echo "========================================================================\n";
echo "  12/DEC v2 STATIC PHOTO SYNCHRONIZER (" . ($apply ? "APPLIED" : "DRY-RUN") . ")\n";
echo "========================================================================\n";
echo "Indexed Student Files : {$res['students_indexed']}\n";
echo "Indexed Faculty Files : {$res['faculty_indexed']}\n";
echo "Matched Students      : {$res['students_matched']}\n";
echo "Matched Faculty       : {$res['faculty_matched']}\n";
foreach ($res['students_details'] as $row) {
    echo "  [STUDENT] #{$row['stage_number']} {$row['name']} -> {$row['url']}\n";
}
foreach ($res['faculty_details'] as $row) {
    echo "  [FACULTY] {$row['name']} -> {$row['url']}\n";
}
if (!$apply) {
    echo "Tip: pass --apply (or click 'Auto-Match Static Folders' in Admin Studio) to save.\n";
}
exit(0);
