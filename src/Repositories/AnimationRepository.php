<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;
use App\Core\Validator;

final class AnimationRepository
{
    private Database $db;
    private string $presetsPath;

    public function __construct(Database $db, string $presetsPath)
    {
        $this->db = $db;
        $this->presetsPath = $presetsPath;
    }

    public function presets(): array
    {
        if (!is_file($this->presetsPath)) {
            return [];
        }
        $decoded = json_decode((string) file_get_contents($this->presetsPath), true);
        return is_array($decoded) ? $decoded : [];
    }

    public function allConfigs(): array
    {
        $rows = $this->db->fetchAll('SELECT * FROM animation_configs ORDER BY section_key ASC');
        $map = [];
        foreach ($rows as $r) {
            $key = (string) $r['section_key'];
            $map[$key] = [
                'section_key' => $key,
                'label_ar'    => (string) ($r['label_ar'] ?? $key),
                'label_en'    => (string) ($r['label_en'] ?? $key),
                'preset_key'  => (string) ($r['preset_key'] ?? 'monolith_rise'),
                'duration_ms' => (int) ($r['duration_ms'] ?? 750),
                'stagger_ms'  => (int) ($r['stagger_ms'] ?? 60),
                'delay_ms'    => (int) ($r['delay_ms'] ?? 0),
                'intensity'   => (float) ($r['intensity'] ?? 1.0),
                'item_count'  => (int) ($r['item_count'] ?? 24),
                'easing'      => (string) ($r['easing'] ?? 'power3.out'),
                'enabled'     => ((int) ($r['enabled'] ?? 1)) === 1,
            ];
        }
        return $map;
    }

    public function saveConfig(string $sectionKey, array $in): void
    {
        $existing = $this->db->fetchOne('SELECT * FROM animation_configs WHERE section_key = :k', [':k' => $sectionKey]);
        $labelAr = Validator::cleanString($in['label_ar'] ?? ($existing['label_ar'] ?? $sectionKey), 160);
        $labelEn = Validator::cleanString($in['label_en'] ?? ($existing['label_en'] ?? $sectionKey), 160);

        $this->db->execute(
            'INSERT INTO animation_configs (
                section_key, label_ar, label_en, preset_key, duration_ms, stagger_ms, delay_ms, intensity, item_count, easing, enabled
             ) VALUES (
                :k, :la, :le, :pk, :dur, :stg, :dly, :int, :cnt, :eas, :en
             ) ON DUPLICATE KEY UPDATE
                preset_key = VALUES(preset_key),
                duration_ms = VALUES(duration_ms),
                stagger_ms = VALUES(stagger_ms),
                delay_ms = VALUES(delay_ms),
                intensity = VALUES(intensity),
                item_count = VALUES(item_count),
                easing = VALUES(easing),
                enabled = VALUES(enabled)',
            [
                ':k'   => $sectionKey,
                ':la'  => $labelAr,
                ':le'  => $labelEn,
                ':pk'  => Validator::cleanSlug($in['preset_key'] ?? 'monolith_rise', 64) ?: 'monolith_rise',
                ':dur' => Validator::clampInt($in['duration_ms'] ?? 750, 100, 5000, 750),
                ':stg' => Validator::clampInt($in['stagger_ms'] ?? 60, 0, 1000, 60),
                ':dly' => Validator::clampInt($in['delay_ms'] ?? 0, 0, 3000, 0),
                ':int' => round(Validator::clampFloat($in['intensity'] ?? 1.0, 0.2, 2.5, 1.0), 2),
                ':cnt' => Validator::clampInt($in['item_count'] ?? 24, 1, 200, 24),
                ':eas' => Validator::cleanString($in['easing'] ?? 'power3.out', 48) ?: 'power3.out',
                ':en'  => !empty($in['enabled']) ? 1 : 0,
            ]
        );
    }
}
