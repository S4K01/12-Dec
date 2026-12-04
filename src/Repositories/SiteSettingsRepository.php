<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;

final class SiteSettingsRepository
{
    private Database $db;
    private array $defaults;
    private array $palettes;

    public function __construct(Database $db, array $brandingDefaults, array $palettes = [])
    {
        $this->db = $db;
        $this->defaults = $brandingDefaults;
        $this->palettes = $palettes;
    }

    public function allSettings(): array
    {
        $rows = $this->db->fetchAll('SELECT setting_key, setting_value FROM site_settings');
        $map = [];
        foreach ($rows as $r) {
            $map[(string) $r['setting_key']] = (string) ($r['setting_value'] ?? '');
        }
        return array_merge($this->defaultFlatSettings(), $map);
    }

    public function getMergedBranding(): array
    {
        $s = $this->allSettings();
        $merged = $this->defaults;
        foreach ($s as $k => $v) {
            if ($v !== '' || str_ends_with($k, '_enabled') || str_starts_with($k, 'show_')) {
                $merged[$k] = $v;
            }
        }
        $paletteKey = (string) ($merged['active_palette'] ?? 'monolith_gold');
        if (!isset($this->palettes[$paletteKey])) {
            $paletteKey = 'monolith_gold';
        }
        $merged['active_palette'] = $paletteKey;
        $merged['palette_meta'] = $this->palettes[$paletteKey] ?? [];
        return $merged;
    }

    public function isMobileBlockerEnabled(): bool
    {
        $val = $this->db->fetchValue("SELECT setting_value FROM site_settings WHERE setting_key = 'mobile_blocker_enabled'");
        if ($val === null) {
            return true;
        }
        return in_array(strtolower(trim((string) $val)), ['1', 'true', 'yes', 'on'], true);
    }

    public function saveMany(array $pairs): void
    {
        $this->db->beginTransaction();
        try {
            foreach ($pairs as $key => $val) {
                $cleanKey = preg_replace('/[^a-z0-9_]/i', '', (string) $key);
                if ($cleanKey === '') {
                    continue;
                }
                $this->db->execute(
                    'INSERT INTO site_settings (setting_key, setting_value)
                     VALUES (:k, :v)
                     ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)',
                    [':k' => substr($cleanKey, 0, 100), ':v' => (string) $val]
                );
            }
            $this->db->commit();
        } catch (\Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function getMosaicConfig(): array
    {
        $s = $this->allSettings();
        return [
            'min_tile_width'  => max(120, min(420, (int) ($s['mosaic_min_tile_w'] ?? 195))),
            'min_tile_height' => max(140, min(520, (int) ($s['mosaic_min_tile_h'] ?? 240))),
            'gutter'          => max(6, min(44, (int) ($s['mosaic_gutter'] ?? 16))),
            'aspect_ratio'    => max(0.55, min(1.50, (float) ($s['mosaic_aspect_ratio'] ?? 0.80))),
            'batch_size'      => max(4, min(60, (int) ($s['mosaic_batch_size'] ?? 12))),
        ];
    }

    public function getSection2Style(): array
    {
        $s = $this->allSettings();
        $allowedLayouts = ['spiral_3d', 'stage_spotlight', 'editorial_split', 'royal_podium', 'timeline_carousel', 'cinematic_grid'];
        $layout = in_array($s['sec2_layout'] ?? '', $allowedLayouts, true) ? (string) $s['sec2_layout'] : 'spiral_3d';
        return [
            'layout'         => $layout,
            'bg_color'       => (string) ($s['sec2_bg_color'] ?? '#0B0E17'),
            'accent_color'   => (string) ($s['sec2_accent_color'] ?? '#D4AF37'),
            'text_scale'     => max(0.8, min(1.4, (float) ($s['sec2_text_scale'] ?? 1.0))),
            'visible_photos' => max(1, min(6, (int) ($s['sec2_visible_photos'] ?? 3))),
            'transition_ms'  => max(200, min(2200, (int) ($s['sec2_transition_ms'] ?? 750))),
        ];
    }

    private function defaultFlatSettings(): array
    {
        $flat = [
            'mobile_blocker_enabled' => '1',
            'active_palette'         => 'monolith_gold',
            'color_mode'             => 'dark',
            'show_program_strip'     => '1',
            'show_memories_wall'     => '1',
            'show_honor_strip'       => '1',
            'sec2_layout'            => 'spiral_3d',
            'sec2_bg_color'          => '#0B0E17',
            'sec2_accent_color'      => '#D4AF37',
            'sec2_text_scale'        => '1.00',
            'sec2_visible_photos'    => '3',
            'sec2_transition_ms'     => '750',
            'mosaic_min_tile_w'      => '195',
            'mosaic_min_tile_h'      => '240',
            'mosaic_gutter'          => '16',
            'mosaic_aspect_ratio'    => '0.80',
            'mosaic_batch_size'      => '12',
        ];
        foreach ($this->defaults as $k => $v) {
            if (is_string($v)) {
                $flat[$k] = $v;
            }
        }
        return $flat;
    }
}
