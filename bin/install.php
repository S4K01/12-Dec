<?php
declare(strict_types=1);

/**
 * 12/DEC Project 2 v2 — Idempotent Schema & Rich Localhost Ceremony Installer.
 */

$rootDir = dirname(__DIR__);
require_once $rootDir . '/src/Core/Autoloader.php';
\App\Core\Autoloader::register($rootDir . '/src');

$bootstrap = new \App\Core\Bootstrap($rootDir);

$maxAttempts = 20;
$db = null;
for ($attempt = 1; $attempt <= $maxAttempts; $attempt++) {
    try {
        $db = new \App\Core\Database($bootstrap->dbConfig);
        break;
    } catch (\Throwable $e) {
        if ($attempt === $maxAttempts) {
            fwrite(STDERR, "MySQL connection failed after {$maxAttempts} attempts: {$e->getMessage()}\n");
            exit(1);
        }
        sleep(2);
    }
}

foreach (['schema.sql', 'seed.sql'] as $sqlFile) {
    $fullPath = $rootDir . '/database/' . $sqlFile;
    if (!is_file($fullPath)) {
        fwrite(STDERR, "Missing SQL file: {$fullPath}\n");
        exit(1);
    }
    $sql = (string) file_get_contents($fullPath);
    $db->pdo()->exec($sql);
}

$grads = (int) $db->fetchValue('SELECT COUNT(*) FROM graduates');
$depts = (int) $db->fetchValue('SELECT COUNT(*) FROM departments');
$fac   = (int) $db->fetchValue('SELECT COUNT(*) FROM faculty_members');
$blks  = (int) $db->fetchValue('SELECT COUNT(*) FROM section2_blocks');

echo "[INSTALL PASS] 12/DEC Stage Studio v2 initialized cleanly (Zero-Security Localhost Mode).\n";
echo "  -> Departments: {$depts} | Graduates: {$grads} | Faculty: {$fac} | Section 2 Blocks: {$blks}\n";
exit(0);
