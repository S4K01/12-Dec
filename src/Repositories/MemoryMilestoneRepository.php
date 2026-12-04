<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;

final class MemoryMilestoneRepository
{
    private Database $db;

    public function __construct(Database $db)
    {
        $this->db = $db;
    }

    public function allOrdered(bool $visibleOnly = true): array
    {
        $where = $visibleOnly ? 'WHERE is_visible = 1' : '';
        $rows = $this->db->fetchAll("SELECT * FROM class_memories {$where} ORDER BY display_order ASC, id ASC");
        return array_map(fn(array $r): array => $this->hydrate($r), $rows);
    }

    public function save(array $d): int
    {
        $id = (int) ($d['id'] ?? 0);
        $params = [
            ':yl'  => (string) ($d['year_label'] ?? '2026'),
            ':ba'  => (string) ($d['badge_ar'] ?? ''),
            ':be'  => (string) ($d['badge_en'] ?? ''),
            ':ta'  => (string) ($d['title_ar'] ?? ''),
            ':te'  => (string) ($d['title_en'] ?? ''),
            ':sa'  => (string) ($d['story_ar'] ?? ''),
            ':se'  => (string) ($d['story_en'] ?? ''),
            ':ph'  => (string) ($d['photo_url'] ?? '/assets/demo/grad_01.svg'),
            ':ac'  => (string) ($d['accent_color'] ?? '#D4AF37'),
            ':vis' => array_key_exists('is_visible', $d) ? (!empty($d['is_visible']) ? 1 : 0) : 1,
        ];

        if ($id > 0) {
            $params[':id'] = $id;
            $this->db->execute(
                'UPDATE class_memories SET
                    year_label = :yl, badge_ar = :ba, badge_en = :be, title_ar = :ta, title_en = :te,
                    story_ar = :sa, story_en = :se, photo_url = :ph, accent_color = :ac, is_visible = :vis
                 WHERE id = :id',
                $params
            );
            return $id;
        }

        $nextOrder = (int) $this->db->fetchValue('SELECT COALESCE(MAX(display_order), 0) + 1 FROM class_memories');
        $params[':ord'] = $nextOrder;
        $this->db->execute(
            'INSERT INTO class_memories (
                display_order, year_label, badge_ar, badge_en, title_ar, title_en, story_ar, story_en, photo_url, accent_color, is_visible
             ) VALUES (:ord, :yl, :ba, :be, :ta, :te, :sa, :se, :ph, :ac, :vis)',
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
                    $this->db->execute('UPDATE class_memories SET display_order = :p WHERE id = :id', [':p' => $pos++, ':id' => $id]);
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
            $this->db->execute('DELETE FROM class_memories WHERE id = :id', [':id' => $id]);
        }
    }

    private function hydrate(array $r): array
    {
        return [
            'id'            => (int) $r['id'],
            'display_order' => (int) $r['display_order'],
            'year_label'    => (string) ($r['year_label'] ?? '2026'),
            'badge_ar'      => (string) ($r['badge_ar'] ?? ''),
            'badge_en'      => (string) ($r['badge_en'] ?? ''),
            'title_ar'      => (string) ($r['title_ar'] ?? ''),
            'title_en'      => (string) ($r['title_en'] ?? ''),
            'story_ar'      => (string) ($r['story_ar'] ?? ''),
            'story_en'      => (string) ($r['story_en'] ?? ''),
            'photo_url'     => (string) ($r['photo_url'] ?? '/assets/demo/grad_01.svg'),
            'accent_color'  => (string) ($r['accent_color'] ?? '#D4AF37'),
            'is_visible'    => ((int) ($r['is_visible'] ?? 1)) === 1,
        ];
    }
}
