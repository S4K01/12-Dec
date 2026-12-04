<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;

final class FacultyRepository
{
    private Database $db;

    public function __construct(Database $db)
    {
        $this->db = $db;
    }

    public function allOrdered(bool $visibleOnly = true): array
    {
        $where = $visibleOnly ? 'WHERE is_visible = 1' : '';
        $rows = $this->db->fetchAll("SELECT * FROM faculty_members {$where} ORDER BY display_order ASC, id ASC");
        return array_map(fn(array $r): array => $this->hydrate($r), $rows);
    }

    public function findById(int $id): ?array
    {
        $row = $this->db->fetchOne('SELECT * FROM faculty_members WHERE id = :id', [':id' => $id]);
        return $row ? $this->hydrate($row) : null;
    }

    public function save(array $d): int
    {
        $id = (int) ($d['id'] ?? 0);
        $params = [
            ':na'   => (string) ($d['full_name_ar'] ?? ''),
            ':ne'   => (string) ($d['full_name_en'] ?? ''),
            ':ta'   => (string) ($d['academic_title_ar'] ?? ''),
            ':te'   => (string) ($d['academic_title_en'] ?? ''),
            ':da'   => (string) ($d['department_ar'] ?? ''),
            ':de'   => (string) ($d['department_en'] ?? ''),
            ':ra'   => (string) ($d['role_ar'] ?? ''),
            ':re'   => (string) ($d['role_en'] ?? ''),
            ':ma'   => (string) ($d['message_ar'] ?? ''),
            ':me'   => (string) ($d['message_en'] ?? ''),
            ':ph'   => (string) ($d['photo_url'] ?? '/assets/demo/prof_01.svg'),
            ':fx'   => max(0, min(100, (int) ($d['focal_x'] ?? 50))),
            ':fy'   => max(0, min(100, (int) ($d['focal_y'] ?? 28))),
            ':dean' => !empty($d['is_dean_highlight']) ? 1 : 0,
            ':feat' => !empty($d['is_featured']) ? 1 : 0,
            ':vis'  => array_key_exists('is_visible', $d) ? (!empty($d['is_visible']) ? 1 : 0) : 1,
        ];

        if ($id > 0) {
            $params[':id'] = $id;
            $this->db->execute(
                'UPDATE faculty_members SET
                    full_name_ar = :na, full_name_en = :ne, academic_title_ar = :ta, academic_title_en = :te,
                    department_ar = :da, department_en = :de, role_ar = :ra, role_en = :re,
                    message_ar = :ma, message_en = :me, photo_url = :ph, focal_x = :fx, focal_y = :fy,
                    is_dean_highlight = :dean, is_featured = :feat, is_visible = :vis, is_demo = 0
                 WHERE id = :id',
                $params
            );
            return $id;
        }

        $nextOrder = (int) $this->db->fetchValue('SELECT COALESCE(MAX(display_order), 0) + 1 FROM faculty_members');
        $params[':ord'] = $nextOrder;
        $this->db->execute(
            'INSERT INTO faculty_members (
                display_order, full_name_ar, full_name_en, academic_title_ar, academic_title_en,
                department_ar, department_en, role_ar, role_en, message_ar, message_en,
                photo_url, focal_x, focal_y, is_dean_highlight, is_featured, is_visible, is_demo
             ) VALUES (:ord, :na, :ne, :ta, :te, :da, :de, :ra, :re, :ma, :me, :ph, :fx, :fy, :dean, :feat, :vis, 0)',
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
                    $this->db->execute('UPDATE faculty_members SET display_order = :p WHERE id = :id', [':p' => $pos++, ':id' => $id]);
                }
            }
            $this->db->commit();
        } catch (\Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function updatePhoto(int $id, string $photoUrl, int $focalX = 50, int $focalY = 28): void
    {
        $this->db->execute(
            'UPDATE faculty_members SET photo_url = :u, focal_x = :fx, focal_y = :fy WHERE id = :id',
            [':u' => $photoUrl, ':fx' => max(0, min(100, $focalX)), ':fy' => max(0, min(100, $focalY)), ':id' => $id]
        );
    }

    public function delete(int $id): void
    {
        if ($id > 0) {
            $this->db->execute('DELETE FROM faculty_members WHERE id = :id', [':id' => $id]);
        }
    }

    private function hydrate(array $r): array
    {
        return [
            'id'                => (int) $r['id'],
            'display_order'     => (int) $r['display_order'],
            'full_name_ar'      => (string) ($r['full_name_ar'] ?? ''),
            'full_name_en'      => (string) ($r['full_name_en'] ?? ''),
            'academic_title_ar' => (string) ($r['academic_title_ar'] ?? ''),
            'academic_title_en' => (string) ($r['academic_title_en'] ?? ''),
            'department_ar'     => (string) ($r['department_ar'] ?? ''),
            'department_en'     => (string) ($r['department_en'] ?? ''),
            'role_ar'           => (string) ($r['role_ar'] ?? ''),
            'role_en'           => (string) ($r['role_en'] ?? ''),
            'message_ar'        => (string) ($r['message_ar'] ?? ''),
            'message_en'        => (string) ($r['message_en'] ?? ''),
            'photo_url'         => (string) ($r['photo_url'] ?? '/assets/demo/prof_01.svg'),
            'focal_x'           => (int) ($r['focal_x'] ?? 50),
            'focal_y'           => (int) ($r['focal_y'] ?? 28),
            'is_dean_highlight' => ((int) ($r['is_dean_highlight'] ?? 0)) === 1,
            'is_featured'       => ((int) ($r['is_featured'] ?? 0)) === 1,
            'is_visible'        => ((int) ($r['is_visible'] ?? 1)) === 1,
            'is_demo'           => ((int) ($r['is_demo'] ?? 0)) === 1,
        ];
    }
}
