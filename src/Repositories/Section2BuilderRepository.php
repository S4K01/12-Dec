<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;

final class Section2BuilderRepository
{
    private Database $db;

    public function __construct(Database $db)
    {
        $this->db = $db;
    }

    public function allBlocks(bool $visibleOnly = true): array
    {
        $where = $visibleOnly ? 'WHERE is_visible = 1' : '';
        $rows = $this->db->fetchAll("SELECT * FROM section2_blocks {$where} ORDER BY display_order ASC, id ASC");
        return array_map(fn(array $r): array => [
            'id'               => (int) $r['id'],
            'block_key'        => (string) $r['block_key'],
            'block_type'       => (string) $r['block_type'],
            'title_ar'         => (string) ($r['title_ar'] ?? ''),
            'title_en'         => (string) ($r['title_en'] ?? ''),
            'display_order'    => (int) ($r['display_order'] ?? 1),
            'is_visible'       => ((int) ($r['is_visible'] ?? 1)) === 1,
            'animation_preset' => (string) ($r['animation_preset'] ?? 'monolith_rise'),
            'span_cols'        => max(1, min(2, (int) ($r['span_cols'] ?? 2))),
            'config'           => is_string($r['config_json'] ?? null) ? (json_decode($r['config_json'], true) ?: []) : [],
        ], $rows);
    }

    public function saveBlock(array $d): int
    {
        $id = (int) ($d['id'] ?? 0);
        $key = (string) ($d['block_key'] ?? '');
        if ($key === '') {
            $key = 'blk_' . substr(md5(uniqid('', true)), 0, 8);
        }
        $cfgJson = json_encode((object) ($d['config'] ?? []), JSON_UNESCAPED_UNICODE);
        $spanCols = max(1, min(2, (int) ($d['span_cols'] ?? 2)));

        if ($id > 0) {
            $this->db->execute(
                'UPDATE section2_blocks
                 SET title_ar = :ta, title_en = :te, is_visible = :vis, animation_preset = :ap, span_cols = :sc, config_json = :cfg
                 WHERE id = :id',
                [
                    ':ta'  => (string) ($d['title_ar'] ?? ''),
                    ':te'  => (string) ($d['title_en'] ?? ''),
                    ':vis' => !empty($d['is_visible']) ? 1 : 0,
                    ':ap'  => (string) ($d['animation_preset'] ?? 'monolith_rise'),
                    ':sc'  => $spanCols,
                    ':cfg' => $cfgJson,
                    ':id'  => $id,
                ]
            );
            return $id;
        }

        $nextOrder = (int) $this->db->fetchValue('SELECT COALESCE(MAX(display_order), 0) + 1 FROM section2_blocks');
        $this->db->execute(
            'INSERT INTO section2_blocks (block_key, block_type, title_ar, title_en, display_order, is_visible, animation_preset, span_cols, config_json)
             VALUES (:bk, :bt, :ta, :te, :ord, :vis, :ap, :sc, :cfg)',
            [
                ':bk'  => $key,
                ':bt'  => (string) ($d['block_type'] ?? 'custom_text_block'),
                ':ta'  => (string) ($d['title_ar'] ?? ''),
                ':te'  => (string) ($d['title_en'] ?? ''),
                ':ord' => $nextOrder,
                ':vis' => !empty($d['is_visible']) ? 1 : 0,
                ':ap'  => (string) ($d['animation_preset'] ?? 'monolith_rise'),
                ':sc'  => $spanCols,
                ':cfg' => $cfgJson,
            ]
        );
        return $this->db->lastInsertId();
    }

    public function reorderBlocks(array $orderedIds): void
    {
        $this->db->beginTransaction();
        try {
            $pos = 1;
            foreach ($orderedIds as $rawId) {
                $id = (int) $rawId;
                if ($id > 0) {
                    $this->db->execute('UPDATE section2_blocks SET display_order = :p WHERE id = :id', [':p' => $pos++, ':id' => $id]);
                }
            }
            $this->db->commit();
        } catch (\Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function deleteBlock(int $id): void
    {
        if ($id > 0) {
            $this->db->execute('DELETE FROM section2_blocks WHERE id = :id', [':id' => $id]);
        }
    }

    public function allCustomFields(bool $visibleOnly = true): array
    {
        $where = $visibleOnly ? 'WHERE is_visible = 1' : '';
        $rows = $this->db->fetchAll("SELECT * FROM section2_custom_fields {$where} ORDER BY display_order ASC, id ASC");
        return array_map(static fn(array $r): array => [
            'id'            => (int) $r['id'],
            'field_key'     => (string) $r['field_key'],
            'label_ar'      => (string) $r['label_ar'],
            'label_en'      => (string) $r['label_en'],
            'field_type'    => (string) ($r['field_type'] ?? 'text'),
            'display_order' => (int) ($r['display_order'] ?? 1),
            'is_visible'    => ((int) ($r['is_visible'] ?? 1)) === 1,
        ], $rows);
    }

    public function saveCustomField(array $d): int
    {
        $id = (int) ($d['id'] ?? 0);
        $allowedTypes = ['text', 'badge', 'url', 'multiline'];
        $type = in_array($d['field_type'] ?? 'text', $allowedTypes, true) ? (string) $d['field_type'] : 'text';
        $key = (string) ($d['field_key'] ?? '');
        if ($key === '') {
            $key = 'cf_' . substr(md5(uniqid('', true)), 0, 6);
        }

        if ($id > 0) {
            $this->db->execute(
                'UPDATE section2_custom_fields SET label_ar = :la, label_en = :le, field_type = :ft, is_visible = :vis WHERE id = :id',
                [
                    ':la'  => (string) ($d['label_ar'] ?? ''),
                    ':le'  => (string) ($d['label_en'] ?? ''),
                    ':ft'  => $type,
                    ':vis' => !empty($d['is_visible']) ? 1 : 0,
                    ':id'  => $id,
                ]
            );
            return $id;
        }

        $nextOrder = (int) $this->db->fetchValue('SELECT COALESCE(MAX(display_order), 0) + 1 FROM section2_custom_fields');
        $this->db->execute(
            'INSERT INTO section2_custom_fields (field_key, label_ar, label_en, field_type, display_order, is_visible)
             VALUES (:fk, :la, :le, :ft, :ord, :vis)
             ON DUPLICATE KEY UPDATE label_ar = VALUES(label_ar), label_en = VALUES(label_en), field_type = VALUES(field_type), is_visible = VALUES(is_visible)',
            [
                ':fk'  => $key,
                ':la'  => (string) ($d['label_ar'] ?? ''),
                ':le'  => (string) ($d['label_en'] ?? ''),
                ':ft'  => $type,
                ':ord' => $nextOrder,
                ':vis' => !empty($d['is_visible']) ? 1 : 0,
            ]
        );
        return $this->db->lastInsertId();
    }

    public function deleteCustomField(int $id): void
    {
        if ($id > 0) {
            $this->db->execute('DELETE FROM section2_custom_fields WHERE id = :id', [':id' => $id]);
        }
    }
}
