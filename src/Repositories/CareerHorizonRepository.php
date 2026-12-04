<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;

final class CareerHorizonRepository
{
    private Database $db;

    public function __construct(Database $db)
    {
        $this->db = $db;
    }

    public function allOrdered(bool $visibleOnly = true): array
    {
        $where = $visibleOnly ? 'WHERE is_visible = 1' : '';
        $rows = $this->db->fetchAll("SELECT * FROM career_horizons {$where} ORDER BY display_order ASC, id ASC");
        return array_map(fn(array $r): array => $this->hydrate($r), $rows);
    }

    public function save(array $d): int
    {
        $id = (int) ($d['id'] ?? 0);
        $slug = (string) ($d['slug'] ?? '');
        if ($slug === '') {
            $slug = 'horizon_' . substr(md5(uniqid('', true)), 0, 8);
        }

        $params = [
            ':sl' => $slug,
            ':ic' => (string) ($d['icon_key'] ?? 'ico-compass'),
            ':ta' => (string) ($d['title_ar'] ?? ''),
            ':te' => (string) ($d['title_en'] ?? ''),
            ':sa' => (string) ($d['subtitle_ar'] ?? ''),
            ':se' => (string) ($d['subtitle_en'] ?? ''),
            ':da' => (string) ($d['description_ar'] ?? ''),
            ':de' => (string) ($d['description_en'] ?? ''),
            ':ma' => (string) ($d['market_outlook_ar'] ?? ''),
            ':me' => (string) ($d['market_outlook_en'] ?? ''),
            ':sk' => json_encode(array_values((array) ($d['skills'] ?? [])), JSON_UNESCAPED_UNICODE),
            ':ce' => json_encode(array_values((array) ($d['certifications'] ?? [])), JSON_UNESCAPED_UNICODE),
            ':rm' => json_encode(array_values((array) ($d['roadmap_steps'] ?? [])), JSON_UNESCAPED_UNICODE),
            ':ca' => (string) ($d['cta_label_ar'] ?? ''),
            ':cl' => (string) ($d['cta_label_en'] ?? ''),
            ':cu' => (string) ($d['cta_url'] ?? '#project-3-archive'),
            ':ac' => (string) ($d['accent_color'] ?? '#D4AF37'),
            ':v'  => array_key_exists('is_visible', $d) ? (!empty($d['is_visible']) ? 1 : 0) : 1,
        ];

        if ($id > 0) {
            $params[':id'] = $id;
            $this->db->execute(
                'UPDATE career_horizons SET
                    slug = :sl, icon_key = :ic, title_ar = :ta, title_en = :te,
                    subtitle_ar = :sa, subtitle_en = :se, description_ar = :da, description_en = :de,
                    market_outlook_ar = :ma, market_outlook_en = :me,
                    skills_json = :sk, certifications_json = :ce, roadmap_steps_json = :rm,
                    cta_label_ar = :ca, cta_label_en = :cl, cta_url = :cu, accent_color = :ac, is_visible = :v, is_demo = 0
                 WHERE id = :id',
                $params
            );
            return $id;
        }

        $nextOrder = (int) $this->db->fetchValue('SELECT COALESCE(MAX(display_order), 0) + 1 FROM career_horizons');
        $params[':ord'] = $nextOrder;
        $this->db->execute(
            'INSERT INTO career_horizons (
                display_order, slug, icon_key, title_ar, title_en, subtitle_ar, subtitle_en,
                description_ar, description_en, market_outlook_ar, market_outlook_en,
                skills_json, certifications_json, roadmap_steps_json,
                cta_label_ar, cta_label_en, cta_url, accent_color, is_visible, is_demo
             ) VALUES (:ord, :sl, :ic, :ta, :te, :sa, :se, :da, :de, :ma, :me, :sk, :ce, :rm, :ca, :cl, :cu, :ac, :v, 0)',
            $params
        );
        return $this->db->lastInsertId();
    }

    public function reorder(array $orderedIds): void
    {
        $this->db->beginTransaction();
        try {
            $pos = 1;
            foreach ($orderedIds as $rawId) {
                $id = (int) $rawId;
                if ($id > 0) {
                    $this->db->execute('UPDATE career_horizons SET display_order = :p WHERE id = :id', [':p' => $pos++, ':id' => $id]);
                }
            }
            $this->db->commit();
        } catch (\Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function delete(int $id): void
    {
        if ($id > 0) {
            $this->db->execute('DELETE FROM career_horizons WHERE id = :id', [':id' => $id]);
        }
    }

    private function hydrate(array $r): array
    {
        return [
            'id'                => (int) $r['id'],
            'display_order'     => (int) $r['display_order'],
            'slug'              => (string) $r['slug'],
            'icon_key'          => (string) ($r['icon_key'] ?? 'ico-compass'),
            'title_ar'          => (string) ($r['title_ar'] ?? ''),
            'title_en'          => (string) ($r['title_en'] ?? ''),
            'subtitle_ar'       => (string) ($r['subtitle_ar'] ?? ''),
            'subtitle_en'       => (string) ($r['subtitle_en'] ?? ''),
            'description_ar'    => (string) ($r['description_ar'] ?? ''),
            'description_en'    => (string) ($r['description_en'] ?? ''),
            'market_outlook_ar' => (string) ($r['market_outlook_ar'] ?? ''),
            'market_outlook_en' => (string) ($r['market_outlook_en'] ?? ''),
            'skills'            => is_string($r['skills_json'] ?? null) ? (json_decode($r['skills_json'], true) ?: []) : [],
            'certifications'    => is_string($r['certifications_json'] ?? null) ? (json_decode($r['certifications_json'], true) ?: []) : [],
            'roadmap_steps'     => is_string($r['roadmap_steps_json'] ?? null) ? (json_decode($r['roadmap_steps_json'], true) ?: []) : [],
            'cta_label_ar'      => (string) ($r['cta_label_ar'] ?? ''),
            'cta_label_en'      => (string) ($r['cta_label_en'] ?? ''),
            'cta_url'           => (string) ($r['cta_url'] ?? '#project-3-archive'),
            'accent_color'      => (string) ($r['accent_color'] ?? '#D4AF37'),
            'is_visible'        => ((int) ($r['is_visible'] ?? 1)) === 1,
        ];
    }
}
