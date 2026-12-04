<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;

final class GraduateRepository
{
    private Database $db;

    public function __construct(Database $db)
    {
        $this->db = $db;
    }

    public function allOrdered(bool $visibleOnly = true): array
    {
        $where = $visibleOnly ? 'WHERE is_visible = 1' : '';
        $rows = $this->db->fetchAll("SELECT * FROM graduates {$where} ORDER BY display_order ASC, id ASC");
        return array_map(fn(array $r): array => $this->hydrate($r), $rows);
    }

    public function valedictorians(): array
    {
        $rows = $this->db->fetchAll(
            'SELECT * FROM graduates WHERE is_visible = 1 AND is_valedictorian = 1 ORDER BY gpa_value DESC, display_order ASC'
        );
        return array_map(fn(array $r): array => $this->hydrate($r), $rows);
    }

    public function findById(int $id): ?array
    {
        $row = $this->db->fetchOne('SELECT * FROM graduates WHERE id = :id', [':id' => $id]);
        return $row ? $this->hydrate($row) : null;
    }

    public function searchFiltered(string $query = '', string $dept = '', bool $honorsOnly = false): array
    {
        $conds = [];
        $params = [];
        if ($dept !== '' && strtoupper($dept) !== 'ALL') {
            $conds[] = 'department_code = :dept';
            $params[':dept'] = strtoupper($dept);
        }
        if ($honorsOnly) {
            $conds[] = '(is_valedictorian = 1 OR is_featured = 1)';
        }
        if ($query !== '') {
            $conds[] = '(full_name_ar LIKE :q OR full_name_en LIKE :q OR stage_number LIKE :q OR project_title_ar LIKE :q OR project_title_en LIKE :q)';
            $params[':q'] = '%' . $query . '%';
        }
        $where = $conds ? ('WHERE ' . implode(' AND ', $conds)) : '';
        $rows = $this->db->fetchAll("SELECT * FROM graduates {$where} ORDER BY display_order ASC, id ASC", $params);
        return array_map(fn(array $r): array => $this->hydrate($r), $rows);
    }

    public function save(array $d): int
    {
        $id = (int) ($d['id'] ?? 0);
        $gpa = isset($d['gpa_value']) && $d['gpa_value'] !== '' && is_numeric($d['gpa_value'])
            ? round(max(0.0, min(4.0, (float) $d['gpa_value'])), 2)
            : null;

        $params = [
            ':sn'   => (string) ($d['stage_number'] ?? ''),
            ':na'   => (string) ($d['full_name_ar'] ?? ''),
            ':ne'   => (string) ($d['full_name_en'] ?? ''),
            ':nka'  => (string) ($d['nickname_ar'] ?? ''),
            ':nke'  => (string) ($d['nickname_en'] ?? ''),
            ':dept' => strtoupper((string) ($d['department_code'] ?? 'MIS')),
            ':spa'  => (string) ($d['specialization_ar'] ?? ''),
            ':spe'  => (string) ($d['specialization_en'] ?? ''),
            ':gpv'  => $gpa,
            ':gpa'  => (string) ($d['gpa_honors_ar'] ?? ''),
            ':gpe'  => (string) ($d['gpa_honors_en'] ?? ''),
            ':pta'  => (string) ($d['project_title_ar'] ?? ''),
            ':pte'  => (string) ($d['project_title_en'] ?? ''),
            ':psa'  => (string) ($d['project_summary_ar'] ?? ''),
            ':pse'  => (string) ($d['project_summary_en'] ?? ''),
            ':ts'   => json_encode(array_values((array) ($d['tech_stack'] ?? [])), JSON_UNESCAPED_UNICODE),
            ':qa'   => (string) ($d['quote_ar'] ?? ''),
            ':qe'   => (string) ($d['quote_en'] ?? ''),
            ':dda'  => (string) ($d['dedication_ar'] ?? ''),
            ':dde'  => (string) ($d['dedication_en'] ?? ''),
            ':ach'  => json_encode(array_values((array) ($d['achievements'] ?? [])), JSON_UNESCAPED_UNICODE),
            ':cf'   => json_encode((object) ($d['custom_fields'] ?? []), JSON_UNESCAPED_UNICODE),
            ':ph'   => (string) ($d['photo_url'] ?? '/assets/demo/grad_01.svg'),
            ':fx'   => max(0, min(100, (int) ($d['focal_x'] ?? 50))),
            ':fy'   => max(0, min(100, (int) ($d['focal_y'] ?? 30))),
            ':gal'  => json_encode(array_values((array) ($d['gallery_photos'] ?? [])), JSON_UNESCAPED_UNICODE),
            ':val'  => !empty($d['is_valedictorian']) ? 1 : 0,
            ':feat' => !empty($d['is_featured']) ? 1 : 0,
            ':vis'  => array_key_exists('is_visible', $d) ? (!empty($d['is_visible']) ? 1 : 0) : 1,
        ];

        if ($id > 0) {
            $params[':id'] = $id;
            $this->db->execute(
                'UPDATE graduates SET
                    stage_number = :sn, full_name_ar = :na, full_name_en = :ne, nickname_ar = :nka, nickname_en = :nke,
                    department_code = :dept, specialization_ar = :spa, specialization_en = :spe, gpa_value = :gpv,
                    gpa_honors_ar = :gpa, gpa_honors_en = :gpe, project_title_ar = :pta, project_title_en = :pte,
                    project_summary_ar = :psa, project_summary_en = :pse, tech_stack_json = :ts,
                    quote_ar = :qa, quote_en = :qe, dedication_ar = :dda, dedication_en = :dde,
                    achievements_json = :ach, custom_fields_json = :cf, photo_url = :ph,
                    focal_x = :fx, focal_y = :fy, gallery_photos_json = :gal,
                    is_valedictorian = :val, is_featured = :feat, is_visible = :vis, is_demo = 0
                 WHERE id = :id',
                $params
            );
            return $id;
        }

        $nextOrder = (int) $this->db->fetchValue('SELECT COALESCE(MAX(display_order), 0) + 1 FROM graduates');
        if ($params[':sn'] === '') {
            $params[':sn'] = str_pad((string) $nextOrder, 3, '0', STR_PAD_LEFT);
        }
        $params[':ord'] = $nextOrder;

        $this->db->execute(
            'INSERT INTO graduates (
                display_order, stage_number, full_name_ar, full_name_en, nickname_ar, nickname_en,
                department_code, specialization_ar, specialization_en, gpa_value, gpa_honors_ar, gpa_honors_en,
                project_title_ar, project_title_en, project_summary_ar, project_summary_en, tech_stack_json,
                quote_ar, quote_en, dedication_ar, dedication_en, achievements_json, custom_fields_json,
                photo_url, focal_x, focal_y, gallery_photos_json, is_valedictorian, is_featured, is_visible, is_demo
             ) VALUES (
                :ord, :sn, :na, :ne, :nka, :nke,
                :dept, :spa, :spe, :gpv, :gpa, :gpe,
                :pta, :pte, :psa, :pse, :ts,
                :qa, :qe, :dda, :dde, :ach, :cf,
                :ph, :fx, :fy, :gal, :val, :feat, :vis, 0
             )',
            $params
        );
        return $this->db->lastInsertId();
    }

    public function reorder(array $orderedIds): int
    {
        $this->db->beginTransaction();
        $count = 0;
        try {
            $pos = 1;
            foreach ($orderedIds as $rawId) {
                $id = (int) $rawId;
                if ($id > 0) {
                    $this->db->execute('UPDATE graduates SET display_order = :p WHERE id = :id', [':p' => $pos++, ':id' => $id]);
                    $count++;
                }
            }
            $this->db->commit();
            return $count;
        } catch (\Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function updatePhoto(int $id, string $photoUrl, int $focalX = 50, int $focalY = 30): void
    {
        $this->db->execute(
            'UPDATE graduates SET photo_url = :u, focal_x = :fx, focal_y = :fy WHERE id = :id',
            [':u' => $photoUrl, ':fx' => max(0, min(100, $focalX)), ':fy' => max(0, min(100, $focalY)), ':id' => $id]
        );
    }

    public function toggleFlags(int $id, array $flags): ?array
    {
        $cur = $this->findById($id);
        if ($cur === null) {
            return null;
        }
        $vis = array_key_exists('is_visible', $flags) ? (!empty($flags['is_visible']) ? 1 : 0) : ($cur['is_visible'] ? 1 : 0);
        $feat = array_key_exists('is_featured', $flags) ? (!empty($flags['is_featured']) ? 1 : 0) : ($cur['is_featured'] ? 1 : 0);
        $val = array_key_exists('is_valedictorian', $flags) ? (!empty($flags['is_valedictorian']) ? 1 : 0) : ($cur['is_valedictorian'] ? 1 : 0);
        $this->db->execute(
            'UPDATE graduates SET is_visible = :v, is_featured = :f, is_valedictorian = :val WHERE id = :id',
            [':v' => $vis, ':f' => $feat, ':val' => $val, ':id' => $id]
        );
        return $this->findById($id);
    }

    public function delete(int $id): void
    {
        if ($id > 0) {
            $this->db->execute('DELETE FROM graduates WHERE id = :id', [':id' => $id]);
        }
    }

    public function countSummary(): array
    {
        $row = $this->db->fetchOne(
            'SELECT
                COUNT(*) AS total,
                COALESCE(SUM(CASE WHEN is_visible = 1 THEN 1 ELSE 0 END), 0) AS visible_count,
                COALESCE(SUM(CASE WHEN is_valedictorian = 1 THEN 1 ELSE 0 END), 0) AS valedictorian_count,
                COALESCE(SUM(CASE WHEN is_featured = 1 THEN 1 ELSE 0 END), 0) AS featured_count,
                COALESCE(SUM(CASE WHEN is_demo = 1 THEN 1 ELSE 0 END), 0) AS demo_count,
                COALESCE(SUM(CASE WHEN photo_url NOT LIKE "/assets/demo/%" THEN 1 ELSE 0 END), 0) AS real_photo_count
             FROM graduates'
        ) ?: [];

        $byDeptRows = $this->db->fetchAll(
            'SELECT department_code, COUNT(*) AS cnt FROM graduates WHERE is_visible = 1 GROUP BY department_code ORDER BY cnt DESC'
        );
        $byDept = [];
        foreach ($byDeptRows as $r) {
            $byDept[(string) $r['department_code']] = (int) $r['cnt'];
        }

        return [
            'total'               => (int) ($row['total'] ?? 0),
            'visible_count'       => (int) ($row['visible_count'] ?? 0),
            'valedictorian_count' => (int) ($row['valedictorian_count'] ?? 0),
            'featured_count'      => (int) ($row['featured_count'] ?? 0),
            'demo_count'          => (int) ($row['demo_count'] ?? 0),
            'real_photo_count'    => (int) ($row['real_photo_count'] ?? 0),
            'by_department'       => $byDept,
        ];
    }

    public function purgeDemoData(): array
    {
        $g = $this->db->execute('DELETE FROM graduates WHERE is_demo = 1');
        $f = $this->db->execute('DELETE FROM faculty_members WHERE is_demo = 1');
        return ['graduates_deleted' => $g, 'faculty_deleted' => $f];
    }

    private function hydrate(array $r): array
    {
        return [
            'id'                 => (int) $r['id'],
            'display_order'      => (int) $r['display_order'],
            'stage_number'       => (string) ($r['stage_number'] ?? ''),
            'full_name_ar'       => (string) ($r['full_name_ar'] ?? ''),
            'full_name_en'       => (string) ($r['full_name_en'] ?? ''),
            'nickname_ar'        => (string) ($r['nickname_ar'] ?? ''),
            'nickname_en'        => (string) ($r['nickname_en'] ?? ''),
            'department_code'    => (string) ($r['department_code'] ?? 'MIS'),
            'specialization_ar'  => (string) ($r['specialization_ar'] ?? ''),
            'specialization_en'  => (string) ($r['specialization_en'] ?? ''),
            'gpa_value'          => $r['gpa_value'] !== null ? (float) $r['gpa_value'] : null,
            'gpa_honors_ar'      => (string) ($r['gpa_honors_ar'] ?? ''),
            'gpa_honors_en'      => (string) ($r['gpa_honors_en'] ?? ''),
            'project_title_ar'   => (string) ($r['project_title_ar'] ?? ''),
            'project_title_en'   => (string) ($r['project_title_en'] ?? ''),
            'project_summary_ar' => (string) ($r['project_summary_ar'] ?? ''),
            'project_summary_en' => (string) ($r['project_summary_en'] ?? ''),
            'tech_stack'         => $this->decodeList($r['tech_stack_json'] ?? null),
            'quote_ar'           => (string) ($r['quote_ar'] ?? ''),
            'quote_en'           => (string) ($r['quote_en'] ?? ''),
            'dedication_ar'      => (string) ($r['dedication_ar'] ?? ''),
            'dedication_en'      => (string) ($r['dedication_en'] ?? ''),
            'achievements'       => $this->decodeList($r['achievements_json'] ?? null),
            'custom_fields'      => $this->decodeMap($r['custom_fields_json'] ?? null),
            'photo_url'          => (string) ($r['photo_url'] ?? '/assets/demo/grad_01.svg'),
            'focal_x'            => (int) ($r['focal_x'] ?? 50),
            'focal_y'            => (int) ($r['focal_y'] ?? 30),
            'gallery_photos'     => $this->decodeList($r['gallery_photos_json'] ?? null),
            'is_valedictorian'   => ((int) ($r['is_valedictorian'] ?? 0)) === 1,
            'is_featured'        => ((int) ($r['is_featured'] ?? 0)) === 1,
            'is_visible'         => ((int) ($r['is_visible'] ?? 1)) === 1,
            'is_demo'            => ((int) ($r['is_demo'] ?? 0)) === 1,
        ];
    }

    private function decodeList(mixed $raw): array
    {
        if (!is_string($raw) || trim($raw) === '') {
            return [];
        }
        $d = json_decode($raw, true);
        return is_array($d) ? array_values($d) : [];
    }

    private function decodeMap(mixed $raw): array
    {
        if (!is_string($raw) || trim($raw) === '') {
            return [];
        }
        $d = json_decode($raw, true);
        return is_array($d) ? $d : [];
    }
}
