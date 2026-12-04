<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;

final class StageSceneRepository
{
    private Database $db;

    public function __construct(Database $db)
    {
        $this->db = $db;
    }

    public function allOrdered(): array
    {
        $rows = $this->db->fetchAll('SELECT * FROM stage_scenes ORDER BY display_order ASC, id ASC');
        return array_map(fn(array $r): array => $this->hydrate($r), $rows);
    }

    public function findByKeyOrId(string|int $keyOrId): ?array
    {
        if (is_int($keyOrId) || ctype_digit((string) $keyOrId)) {
            $row = $this->db->fetchOne('SELECT * FROM stage_scenes WHERE id = :id', [':id' => (int) $keyOrId]);
        } else {
            $row = $this->db->fetchOne('SELECT * FROM stage_scenes WHERE scene_key = :k', [':k' => (string) $keyOrId]);
        }
        return $row ? $this->hydrate($row) : null;
    }

    public function save(array $d): int
    {
        $id = (int) ($d['id'] ?? 0);
        $key = (string) ($d['scene_key'] ?? '');
        if ($key === '') {
            $key = 'scene_' . substr(md5(uniqid('', true)), 0, 7);
        }

        $params = [
            ':sk'  => $key,
            ':na'  => (string) ($d['name_ar'] ?? ''),
            ':ne'  => (string) ($d['name_en'] ?? ''),
            ':tm'  => (string) ($d['target_mode'] ?? 'standby'),
            ':ef'  => (string) ($d['entrance_effect'] ?? 'spotlight_zoom'),
            ':ba'  => (string) ($d['banner_ar'] ?? ''),
            ':be'  => (string) ($d['banner_en'] ?? ''),
            ':tka' => (string) ($d['ticker_ar'] ?? ''),
            ':tke' => (string) ($d['ticker_en'] ?? ''),
            ':gp'  => array_key_exists('gold_particles', $d) ? (!empty($d['gold_particles']) ? 1 : 0) : 1,
        ];

        if ($id > 0) {
            $params[':id'] = $id;
            $this->db->execute(
                'UPDATE stage_scenes SET
                    scene_key = :sk, name_ar = :na, name_en = :ne, target_mode = :tm, entrance_effect = :ef,
                    banner_ar = :ba, banner_en = :be, ticker_ar = :tka, ticker_en = :tke, gold_particles = :gp
                 WHERE id = :id',
                $params
            );
            return $id;
        }

        $nextOrder = (int) $this->db->fetchValue('SELECT COALESCE(MAX(display_order), 0) + 1 FROM stage_scenes');
        $params[':ord'] = $nextOrder;
        $this->db->execute(
            'INSERT INTO stage_scenes (
                scene_key, name_ar, name_en, target_mode, entrance_effect, banner_ar, banner_en, ticker_ar, ticker_en, gold_particles, display_order
             ) VALUES (:sk, :na, :ne, :tm, :ef, :ba, :be, :tka, :tke, :gp, :ord)',
            $params
        );
        return $this->db->lastInsertId();
    }

    public function delete(int $id): void
    {
        if ($id > 0) {
            $this->db->execute('DELETE FROM stage_scenes WHERE id = :id', [':id' => $id]);
        }
    }

    private function hydrate(array $r): array
    {
        return [
            'id'              => (int) $r['id'],
            'scene_key'       => (string) $r['scene_key'],
            'name_ar'         => (string) ($r['name_ar'] ?? ''),
            'name_en'         => (string) ($r['name_en'] ?? ''),
            'target_mode'     => (string) ($r['target_mode'] ?? 'standby'),
            'entrance_effect' => (string) ($r['entrance_effect'] ?? 'spotlight_zoom'),
            'banner_ar'       => (string) ($r['banner_ar'] ?? ''),
            'banner_en'       => (string) ($r['banner_en'] ?? ''),
            'ticker_ar'       => (string) ($r['ticker_ar'] ?? ''),
            'ticker_en'       => (string) ($r['ticker_en'] ?? ''),
            'gold_particles'  => ((int) ($r['gold_particles'] ?? 1)) === 1,
            'display_order'   => (int) ($r['display_order'] ?? 1),
        ];
    }
}
