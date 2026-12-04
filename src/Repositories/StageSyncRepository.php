<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;

final class StageSyncRepository
{
    private Database $db;

    public function __construct(Database $db)
    {
        $this->db = $db;
    }

    public function getState(): array
    {
        $row = $this->db->fetchOne('SELECT * FROM stage_live_state WHERE id = 1');
        if ($row === null) {
            $this->db->execute(
                "INSERT IGNORE INTO stage_live_state (id, mode, active_graduate_id, active_order_index, reveal_step, entrance_effect, revision)
                 VALUES (1, 'standby', 1, 0, 3, 'spotlight_zoom', 1)"
            );
            $row = $this->db->fetchOne('SELECT * FROM stage_live_state WHERE id = 1') ?: [];
        }

        return [
            'mode'                  => (string) ($row['mode'] ?? 'standby'),
            'active_graduate_id'    => isset($row['active_graduate_id']) && $row['active_graduate_id'] !== null ? (int) $row['active_graduate_id'] : null,
            'active_order_index'    => (int) ($row['active_order_index'] ?? 0),
            'reveal_step'           => max(1, min(3, (int) ($row['reveal_step'] ?? 3))),
            'entrance_effect'       => (string) ($row['entrance_effect'] ?? 'spotlight_zoom'),
            'banner_text_ar'        => (string) ($row['banner_text_ar'] ?? ''),
            'banner_text_en'        => (string) ($row['banner_text_en'] ?? ''),
            'ticker_text_ar'        => (string) ($row['ticker_text_ar'] ?? ''),
            'ticker_text_en'        => (string) ($row['ticker_text_en'] ?? ''),
            'show_ticker'           => ((int) ($row['show_ticker'] ?? 1)) === 1,
            'show_standby_logo'     => ((int) ($row['show_standby_logo'] ?? 1)) === 1,
            'particles_enabled'     => ((int) ($row['particles_enabled'] ?? 1)) === 1,
            'celebration_burst_seq' => (int) ($row['celebration_burst_seq'] ?? 0),
            'countdown_minutes'     => max(1, min(180, (int) ($row['countdown_minutes'] ?? 15))),
            'palette_override'      => (string) ($row['palette_override'] ?? ''),
            'revision'              => (int) ($row['revision'] ?? 1),
            'updated_at'            => (string) ($row['updated_at'] ?? ''),
        ];
    }

    public function updateState(array $patch): array
    {
        $cur = $this->getState();
        $merged = array_merge($cur, $patch);
        $burstSeq = !empty($patch['trigger_celebration'])
            ? ($cur['celebration_burst_seq'] + 1)
            : (int) $merged['celebration_burst_seq'];

        $this->db->execute(
            'UPDATE stage_live_state SET
                mode = :m,
                active_graduate_id = :gid,
                active_order_index = :idx,
                reveal_step = :rs,
                entrance_effect = :ef,
                banner_text_ar = :ba,
                banner_text_en = :be,
                ticker_text_ar = :ta,
                ticker_text_en = :te,
                show_ticker = :st,
                show_standby_logo = :sl,
                particles_enabled = :pe,
                celebration_burst_seq = :cbs,
                countdown_minutes = :cm,
                palette_override = :po,
                revision = revision + 1
             WHERE id = 1',
            [
                ':m'   => (string) $merged['mode'],
                ':gid' => $merged['active_graduate_id'] !== null ? (int) $merged['active_graduate_id'] : null,
                ':idx' => max(0, (int) $merged['active_order_index']),
                ':rs'  => max(1, min(3, (int) $merged['reveal_step'])),
                ':ef'  => (string) $merged['entrance_effect'],
                ':ba'  => (string) $merged['banner_text_ar'],
                ':be'  => (string) $merged['banner_text_en'],
                ':ta'  => (string) $merged['ticker_text_ar'],
                ':te'  => (string) $merged['ticker_text_en'],
                ':st'  => !empty($merged['show_ticker']) ? 1 : 0,
                ':sl'  => !empty($merged['show_standby_logo']) ? 1 : 0,
                ':pe'  => !empty($merged['particles_enabled']) ? 1 : 0,
                ':cbs' => $burstSeq,
                ':cm'  => max(1, min(180, (int) $merged['countdown_minutes'])),
                ':po'  => (string) $merged['palette_override'],
            ]
        );
        return $this->getState();
    }
}
