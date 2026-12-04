<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;

final class DepartmentRepository
{
    private Database $db;

    public function __construct(Database $db)
    {
        $this->db = $db;
    }

    public function allOrdered(bool $visibleOnly = false): array
    {
        $where = $visibleOnly ? 'WHERE is_visible = 1' : '';
        $rows = $this->db->fetchAll("SELECT * FROM departments {$where} ORDER BY display_order ASC, id ASC");
        return array_map(fn(array $r): array => $this->hydrate($r), $rows);
    }

    public function asCodeMap(bool $visibleOnly = true): array
    {
        $map = [];
        foreach ($this->allOrdered($visibleOnly) as $d) {
            $map[$d['code']] = $d;
        }
        return $map;
    }

    public function findById(int $id): ?array
    {
        $row = $this->db->fetchOne('SELECT * FROM departments WHERE id = :id', [':id' => $id]);
        return $row ? $this->hydrate($row) : null;
    }

    public function save(array $data): int
    {
        $id = (int) ($data['id'] ?? 0);
        $code = strtoupper(trim((string) ($data['code'] ?? 'DEPT')));
        if ($id > 0) {
            $this->db->execute(
                'UPDATE departments
                 SET code = :c, name_ar = :na, name_en = :ne, head_name_ar = :ha, head_name_en = :he,
                     accent_color = :ac, icon_key = :ik, is_visible = :vis
                 WHERE id = :id',
                [
                    ':c'   => $code,
                    ':na'  => (string) ($data['name_ar'] ?? $code),
                    ':ne'  => (string) ($data['name_en'] ?? $code),
                    ':ha'  => (string) ($data['head_name_ar'] ?? ''),
                    ':he'  => (string) ($data['head_name_en'] ?? ''),
                    ':ac'  => (string) ($data['accent_color'] ?? '#D4AF37'),
                    ':ik'  => (string) ($data['icon_key'] ?? 'ico-layers'),
                    ':vis' => !empty($data['is_visible']) ? 1 : 0,
                    ':id'  => $id,
                ]
            );
            return $id;
        }

        $nextOrder = (int) $this->db->fetchValue('SELECT COALESCE(MAX(display_order), 0) + 1 FROM departments');
        $this->db->execute(
            'INSERT INTO departments (code, name_ar, name_en, head_name_ar, head_name_en, accent_color, icon_key, display_order, is_visible)
             VALUES (:c, :na, :ne, :ha, :he, :ac, :ik, :ord, :vis)
             ON DUPLICATE KEY UPDATE name_ar = VALUES(name_ar), name_en = VALUES(name_en), head_name_ar = VALUES(head_name_ar),
                                     head_name_en = VALUES(head_name_en), accent_color = VALUES(accent_color), is_visible = VALUES(is_visible)',
            [
                ':c'   => $code,
                ':na'  => (string) ($data['name_ar'] ?? $code),
                ':ne'  => (string) ($data['name_en'] ?? $code),
                ':ha'  => (string) ($data['head_name_ar'] ?? ''),
                ':he'  => (string) ($data['head_name_en'] ?? ''),
                ':ac'  => (string) ($data['accent_color'] ?? '#D4AF37'),
                ':ik'  => (string) ($data['icon_key'] ?? 'ico-layers'),
                ':ord' => $nextOrder,
                ':vis' => !empty($data['is_visible']) ? 1 : 0,
            ]
        );
        return $this->db->lastInsertId() ?: (int) $this->db->fetchValue('SELECT id FROM departments WHERE code = :c', [':c' => $code]);
    }

    public function reorder(array $orderedIds): void
    {
        $this->db->beginTransaction();
        try {
            $pos = 1;
            foreach ($orderedIds as $rawId) {
                $id = (int) $rawId;
                if ($id > 0) {
                    $this->db->execute('UPDATE departments SET display_order = :p WHERE id = :id', [':p' => $pos++, ':id' => $id]);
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
            $this->db->execute('DELETE FROM departments WHERE id = :id', [':id' => $id]);
        }
    }

    private function hydrate(array $r): array
    {
        return [
            'id'            => (int) $r['id'],
            'code'          => (string) $r['code'],
            'name_ar'       => (string) $r['name_ar'],
            'name_en'       => (string) $r['name_en'],
            'head_name_ar'  => (string) ($r['head_name_ar'] ?? ''),
            'head_name_en'  => (string) ($r['head_name_en'] ?? ''),
            'accent_color'  => (string) ($r['accent_color'] ?? '#D4AF37'),
            'icon_key'      => (string) ($r['icon_key'] ?? 'ico-layers'),
            'display_order' => (int) ($r['display_order'] ?? 1),
            'is_visible'    => ((int) ($r['is_visible'] ?? 1)) === 1,
        ];
    }
}
