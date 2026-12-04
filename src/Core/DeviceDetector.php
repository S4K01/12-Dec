<?php
declare(strict_types=1);

namespace App\Core;

final class DeviceDetector
{
    public static function isMobileUserAgent(string $ua): bool
    {
        if ($ua === '') {
            return false;
        }
        return preg_match(
            '/(Android.*Mobile|iPhone|iPod|BlackBerry|IEMobile|Opera Mini|Windows Phone|webOS|Mobile Safari)/i',
            $ua
        ) === 1;
    }

    public static function shouldBlockMobile(Request $request, bool $blockerEnabled): bool
    {
        if (!$blockerEnabled) {
            return false;
        }
        if ($request->query('force_desktop') === '1') {
            return false;
        }
        if ($request->query('simulate_mobile') === '1') {
            return true;
        }
        return self::isMobileUserAgent($request->userAgent());
    }
}
