<?php
declare(strict_types=1);

namespace App\Core;

/**
 * Pure Inline Vector Crest & Architectural Emblem Renderer.
 * Guarantees crisp 4K scalable ceremonial emblems with ZERO external image requests.
 */
final class SvgCrestRenderer
{
    public static function ceremonialSeal(string $mark = '12/DEC', string $year = '2026', int $size = 88): string
    {
        $safeMark = htmlspecialchars($mark, ENT_QUOTES, 'UTF-8');
        $safeYear = htmlspecialchars($year, ENT_QUOTES, 'UTF-8');
        return <<<SVG
<svg class="ceremonial-seal-svg" width="{$size}" height="{$size}" viewBox="0 0 160 160" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
  <circle cx="80" cy="80" r="76" stroke="currentColor" stroke-opacity="0.32" stroke-width="1.2"/>
  <circle cx="80" cy="80" r="68" stroke="currentColor" stroke-width="1.8"/>
  <circle cx="80" cy="80" r="59" stroke="currentColor" stroke-opacity="0.45" stroke-width="1" stroke-dasharray="3 3"/>
  <polygon points="80,28 114,43 80,58 46,43" fill="currentColor" fill-opacity="0.16" stroke="currentColor" stroke-width="1.6"/>
  <path d="M62,51 L62,63 C62,69 98,69 98,63 L98,51" stroke="currentColor" stroke-width="1.5"/>
  <line x1="112" y1="44" x2="112" y2="66" stroke="currentColor" stroke-width="1.5"/>
  <circle cx="112" cy="69" r="2.6" fill="currentColor"/>
  <text x="80" y="96" text-anchor="middle" fill="currentColor" font-family="Georgia, serif" font-size="21" font-weight="700" letter-spacing="2">{$safeMark}</text>
  <line x1="46" y1="106" x2="114" y2="106" stroke="currentColor" stroke-opacity="0.5" stroke-width="1"/>
  <text x="80" y="122" text-anchor="middle" fill="currentColor" fill-opacity="0.85" font-family="sans-serif" font-size="9.5" font-weight="700" letter-spacing="3">CLASS {$safeYear}</text>
</svg>
SVG;
    }

    public static function cornerOrnament(): string
    {
        return <<<SVG
<svg class="corner-ornament-svg" width="36" height="36" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
  <path d="M1 35V5C1 2.79086 2.79086 1 5 1H35" stroke="currentColor" stroke-width="1.4" stroke-opacity="0.65"/>
  <path d="M6 26V8C6 6.89543 6.89543 6 8 6H26" stroke="currentColor" stroke-width="1" stroke-opacity="0.35"/>
  <circle cx="6" cy="6" r="1.8" fill="currentColor"/>
</svg>
SVG;
    }
}
