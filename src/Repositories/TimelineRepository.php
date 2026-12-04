<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;

final class TimelineRepository
{
    private Database $db;

    public function __construct(Database $db)
    {
        $this->db = $db;
    }

    public function allOrdered(bool $visibleOnly = true): array
    {
        $where = $visibleOnly ? 'WHERE is_visible = 1' : '';
        $rows = $this->db->fetchAll("SELECT * FROM ceremony_timeline {$where} ORDER BY display_order ASC, id ASC");
        return array_map(fn(array $r): array => $this->hydrate($r), $rows);
    }

    public function save(array $d): int
    {
        $id = (int) ($d['id'] ?? 0);
        $allowedStatus = ['completed', 'active', 'upcoming'];
        $status = in_array($d['status'] ?? 'upcoming', $allowedStatus, true) ? (string) $d['status'] : 'upcoming';

        $params = [
            ':ts'   => (string) ($d['time_slot'] ?? '18:00'),
            ':dur'  => max(1, min(240, (int) ($d['duration_mins'] ?? 15))),
            ':ta'   => (string) ($d['title_ar'] ?? ''),
            ':te'   => (string) ($d['title_en'] ?? ''),
            ':sa'   => (string) ($d['speaker_ar'] ?? ''),
            ':se'   => (string) ($d['speaker_en'] ?? ''),
            ':da'   => (string) ($d['description_ar'] ?? ''),
            ':de'   => (string) ($d['description_en'] ?? ''),
            ':hint' => (string) ($d['stage_mode_hint'] ?? 'standby'),
            ':st'   => $status,
            ':vis'  => array_key_exists('is_visible', $d) ? (!empty($d['is_visible']) ? 1 : 0) : 1,
        ];

        if ($id > 0) {
            $params[':id'] = $id;
            $this->db->execute(
                'UPDATE ceremony_timeline SET
                    time_slot = :ts, duration_mins = :dur, title_ar = :ta, title_en = :te,
                    speaker_ar = :sa, speaker_en = :se, description_ar = :da, description_en = :de,
                    stage_mode_hint = :hint, status = :st, is_visible = :vis
                 WHERE id = :id',
                $params
            );
            return $id;
        }

        $nextOrder = (int) $this->db->fetchValue('SELECT COALESCE(MAX(display_order), 0) + 1 FROM ceremony_timeline');
        $params[':ord'] = $nextOrder;
        $this->db->execute(
            'INSERT INTO ceremony_timeline (
                display_order, time_slot, duration_mins, title_ar, title_en,
                speaker_ar, speaker_en, description_ar, description_en, stage_mode_hint, status, is_visible
             ) VALUES (:ord, :ts, :dur, :ta, :te, :sa, :se, :da, :de, :hint, :st, :vis)',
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
                    $this->db->execute('UPDATE ceremony_timeline SET display_order = :p WHERE id = :id', [':p' => $pos++, ':id' => $id]);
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
            $this->db->execute('DELETE FROM ceremony_timeline WHERE id = :id', [':id' => $id]);
        }
    }

    private function hydrate(array $r): array
    {
        return [
            'id'              => (int) $r['id'],
            'display_order'   => (int) $r['display_order'],
            'time_slot'       => (string) ($r['time_slot'] ?? '18:00'),
            'duration_mins'   => (int) ($r['duration_mins'] ?? 15),
            'title_ar'        => (string) ($r['title_ar'] ?? ''),
            'title_en'        => (string) ($r['title_en'] ?? ''),
            'speaker_ar'      => (string) ($r['speaker_ar'] ?? ''),
            'speaker_en'      => (string) ($r['speaker_en'] ?? ''),
            'description_ar'  => (string) ($r['description_ar'] ?? ''),
            'description_en'  => (string) ($r['description_en'] ?? ''),
            'stage_mode_hint' => (string) ($r['stage_mode_hint'] ?? 'standby'),
            'status'          => (string) ($r['status'] ?? 'upcoming'),
            'is_visible'      => ((int) ($r['is_visible'] ?? 1)) === 1,
        ];
    }
}
