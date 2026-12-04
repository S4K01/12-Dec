<?php
declare(strict_types=1);

namespace App\Core;

final class Autoloader
{
    public static function register(string $srcDir): void
    {
        $base = rtrim($srcDir, '/\\') . DIRECTORY_SEPARATOR;
        spl_autoload_register(static function (string $class) use ($base): void {
            if (!str_starts_with($class, 'App\\')) {
                return;
            }
            $relative = substr($class, 4);
            $path = $base . str_replace('\\', DIRECTORY_SEPARATOR, $relative) . '.php';
            if (is_file($path)) {
                require_once $path;
            }
        });
    }
}
