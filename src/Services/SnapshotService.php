<?php
declare(strict_types=1);

namespace App\Services;

use App\Core\Database;
use App\Repositories\AnimationRepository;
use App\Repositories\CareerHorizonRepository;
use App\Repositories\DepartmentRepository;
use App\Repositories\FacultyRepository;
use App\Repositories\GraduateRepository;
use App\Repositories\MemoryMilestoneRepository;
use App\Repositories\Section2BuilderRepository;
use App\Repositories\SiteSettingsRepository;
use App\Repositories\StageSceneRepository;
use App\Repositories\TimelineRepository;

/**
 * Full-Site Portable JSON Snapshot Backup & Transactional Restore Service (v2).
 */
final class SnapshotService
{
    private Database $db;
    private SiteSettingsRepository $siteRepo;
    private DepartmentRepository $deptRepo;
    private GraduateRepository $gradRepo;
    private Section2BuilderRepository $s2Repo;
    private FacultyRepository $facultyRepo;
    private CareerHorizonRepository $careerRepo;
    private TimelineRepository $timelineRepo;
    private MemoryMilestoneRepository $memoryRepo;
    private StageSceneRepository $sceneRepo;
    private AnimationRepository $animRepo;

    public function __construct(
        Database $db,
        SiteSettingsRepository $siteRepo,
        DepartmentRepository $deptRepo,
        GraduateRepository $gradRepo,
        Section2BuilderRepository $s2Repo,
        FacultyRepository $facultyRepo,
        CareerHorizonRepository $careerRepo,
        TimelineRepository $timelineRepo,
        MemoryMilestoneRepository $memoryRepo,
        StageSceneRepository $sceneRepo,
        AnimationRepository $animRepo
    ) {
        $this->db = $db;
        $this->siteRepo = $siteRepo;
        $this->deptRepo = $deptRepo;
        $this->gradRepo = $gradRepo;
        $this->s2Repo = $s2Repo;
        $this->facultyRepo = $facultyRepo;
        $this->careerRepo = $careerRepo;
        $this->timelineRepo = $timelineRepo;
        $this->memoryRepo = $memoryRepo;
        $this->sceneRepo = $sceneRepo;
        $this->animRepo = $animRepo;
    }

    public function exportSnapshot(): array
    {
        return [
            'schema_version'         => '12DEC_STAGE_V2',
            'exported_at'            => date('c'),
            'site_settings'          => $this->siteRepo->allSettings(),
            'departments'            => $this->deptRepo->allOrdered(false),
            'graduates'              => $this->gradRepo->allOrdered(false),
            'section2_blocks'        => $this->s2Repo->allBlocks(false),
            'section2_custom_fields' => $this->s2Repo->allCustomFields(false),
            'faculty_members'        => $this->facultyRepo->allOrdered(false),
            'career_horizons'        => $this->careerRepo->allOrdered(false),
            'ceremony_timeline'      => $this->timelineRepo->allOrdered(false),
            'class_memories'         => $this->memoryRepo->allOrdered(false),
            'stage_scenes'           => $this->sceneRepo->allOrdered(),
            'animation_configs'      => array_values($this->animRepo->allConfigs()),
        ];
    }

    public function restoreSnapshot(array $snap): array
    {
        $ver = (string) ($snap['schema_version'] ?? '');
        if (!in_array($ver, ['12DEC_STAGE_V2', '12DEC_P2_V1'], true)) {
            return ['ok' => false, 'error' => 'unsupported_snapshot_version'];
        }

        $counts = [
            'settings' => 0, 'departments' => 0, 'graduates' => 0, 'blocks' => 0,
            'fields' => 0, 'faculty' => 0, 'horizons' => 0, 'timeline' => 0,
            'memories' => 0, 'scenes' => 0, 'animations' => 0,
        ];

        $this->db->beginTransaction();
        try {
            if (!empty($snap['site_settings']) && is_array($snap['site_settings'])) {
                foreach ($snap['site_settings'] as $k => $v) {
                    $this->db->execute(
                        'INSERT INTO site_settings (setting_key, setting_value) VALUES (:k, :v)
                         ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)',
                        [':k' => substr((string) $k, 0, 100), ':v' => (string) $v]
                    );
                    $counts['settings']++;
                }
            }

            if (isset($snap['departments']) && is_array($snap['departments'])) {
                $this->db->execute('DELETE FROM departments');
                foreach ($snap['departments'] as $d) {
                    if (is_array($d)) {
                        $d['id'] = 0;
                        $this->deptRepo->save($d);
                        $counts['departments']++;
                    }
                }
            }

            if (isset($snap['graduates']) && is_array($snap['graduates'])) {
                $this->db->execute('DELETE FROM graduates');
                foreach ($snap['graduates'] as $g) {
                    if (is_array($g)) {
                        $g['id'] = 0;
                        $this->gradRepo->save($g);
                        $counts['graduates']++;
                    }
                }
            }

            if (isset($snap['section2_blocks']) && is_array($snap['section2_blocks'])) {
                $this->db->execute('DELETE FROM section2_blocks');
                foreach ($snap['section2_blocks'] as $b) {
                    if (is_array($b)) {
                        $b['id'] = 0;
                        $this->s2Repo->saveBlock($b);
                        $counts['blocks']++;
                    }
                }
            }

            if (isset($snap['section2_custom_fields']) && is_array($snap['section2_custom_fields'])) {
                $this->db->execute('DELETE FROM section2_custom_fields');
                foreach ($snap['section2_custom_fields'] as $f) {
                    if (is_array($f)) {
                        $f['id'] = 0;
                        $this->s2Repo->saveCustomField($f);
                        $counts['fields']++;
                    }
                }
            }

            if (isset($snap['faculty_members']) && is_array($snap['faculty_members'])) {
                $this->db->execute('DELETE FROM faculty_members');
                foreach ($snap['faculty_members'] as $f) {
                    if (is_array($f)) {
                        $f['id'] = 0;
                        $this->facultyRepo->save($f);
                        $counts['faculty']++;
                    }
                }
            }

            if (isset($snap['career_horizons']) && is_array($snap['career_horizons'])) {
                $this->db->execute('DELETE FROM career_horizons');
                foreach ($snap['career_horizons'] as $c) {
                    if (is_array($c)) {
                        $c['id'] = 0;
                        $this->careerRepo->save($c);
                        $counts['horizons']++;
                    }
                }
            }

            if (isset($snap['ceremony_timeline']) && is_array($snap['ceremony_timeline'])) {
                $this->db->execute('DELETE FROM ceremony_timeline');
                foreach ($snap['ceremony_timeline'] as $t) {
                    if (is_array($t)) {
                        $t['id'] = 0;
                        $this->timelineRepo->save($t);
                        $counts['timeline']++;
                    }
                }
            }

            if (isset($snap['class_memories']) && is_array($snap['class_memories'])) {
                $this->db->execute('DELETE FROM class_memories');
                foreach ($snap['class_memories'] as $m) {
                    if (is_array($m)) {
                        $m['id'] = 0;
                        $this->memoryRepo->save($m);
                        $counts['memories']++;
                    }
                }
            }

            if (isset($snap['stage_scenes']) && is_array($snap['stage_scenes'])) {
                $this->db->execute('DELETE FROM stage_scenes');
                foreach ($snap['stage_scenes'] as $sc) {
                    if (is_array($sc)) {
                        $sc['id'] = 0;
                        $this->sceneRepo->save($sc);
                        $counts['scenes']++;
                    }
                }
            }

            if (isset($snap['animation_configs']) && is_array($snap['animation_configs'])) {
                foreach ($snap['animation_configs'] as $a) {
                    if (is_array($a) && !empty($a['section_key'])) {
                        $this->animRepo->saveConfig((string) $a['section_key'], $a);
                        $counts['animations']++;
                    }
                }
            }

            $this->db->commit();
            return ['ok' => true, 'restored' => $counts];
        } catch (\Throwable $e) {
            $this->db->rollBack();
            return ['ok' => false, 'error' => $e->getMessage()];
        }
    }
}
